$(function () {
  moment.locale('id');

  const NAMA_PENYELENGGARA = { bpsdmd: 'BPSDMD', kabkota: 'Kabupaten/Kota' };
  const FORMAT_TANGGAL = 'YYYY-MM-DD';

  const hariIni = $('body').data('hari-ini');
  const bulanIni = hariIni.slice(0, 7);
  const sudahMasuk = Boolean($('body').data('sudah-masuk'));
  const csrf = $('body').data('csrf');

  let idTersimpan = $('body').data('tersimpan').map(String);
  let daftarPelatihan = [];
  let nomorPermintaan = 0;
  let kalenderSiap = false;

  const filter = bacaFilterDariUrl();

  function bacaFilterDariUrl() {
    const url = new URLSearchParams(location.search);
    const bulan = url.get('bulan') || '';
    const penyelenggara = url.get('penyelenggara') || '';

    return {
      bulan: moment(bulan, 'YYYY-MM', true).isValid() ? bulan : bulanIni,
      tampilan: url.get('tampilan') === 'kalender' ? 'kalender' : 'linimasa',
      jenis: (url.get('jenis') || '').split(',').filter(Boolean),
      penyelenggara: NAMA_PENYELENGGARA[penyelenggara] ? penyelenggara : '',
      cari: url.get('q') || '',
    };
  }

  function simpanKeUrl(idPelatihan) {
    const url = new URLSearchParams({ bulan: filter.bulan });

    if (filter.tampilan === 'kalender') url.set('tampilan', 'kalender');
    if (filter.jenis.length) url.set('jenis', filter.jenis.join(','));
    if (filter.penyelenggara) url.set('penyelenggara', filter.penyelenggara);
    if (filter.cari) url.set('q', filter.cari);
    if (idPelatihan) url.set('id', idPelatihan);

    history.replaceState(null, '', '?' + url);
  }

  function formatRentang(pelatihan, formatBulan = 'MMM') {
    const mulai = moment(pelatihan.mulai);
    const selesai = moment(pelatihan.selesai);
    const lengkap = `D ${formatBulan} YYYY`;

    if (mulai.isSame(selesai, 'day')) {
      return mulai.format(lengkap);
    }
    if (mulai.isSame(selesai, 'month')) {
      return `${mulai.format('D')}–${selesai.format(lengkap)}`;
    }

    const formatMulai = mulai.isSame(selesai, 'year') ? `D ${formatBulan}` : lengkap;
    return `${mulai.format(formatMulai)} – ${selesai.format(lengkap)}`;
  }

  function jumlahHari(pelatihan) {
    return moment(pelatihan.selesai).diff(pelatihan.mulai, 'days') + 1;
  }

  function teksStatus(pelatihan) {
    if (pelatihan.selesai < hariIni) {
      return 'Sudah selesai';
    }
    if (pelatihan.mulai <= hariIni) {
      const hariKe = moment(hariIni).diff(pelatihan.mulai, 'days') + 1;
      return `Sedang berlangsung, hari ke-${hariKe} dari ${jumlahHari(pelatihan)}`;
    }

    const sisaHari = moment(pelatihan.mulai).diff(hariIni, 'days');
    return sisaHari === 1 ? 'Dimulai besok' : `Dimulai ${sisaHari} hari lagi`;
  }

  function sudahDisimpan(id) {
    return idTersimpan.includes(String(id));
  }

  function rincianSingkat(pelatihan) {
    const rincian = [formatRentang(pelatihan)];

    if (pelatihan.lokasi) rincian.push(pelatihan.lokasi);
    if (pelatihan.peserta) rincian.push(`${pelatihan.peserta} orang`);
    if (sudahDisimpan(pelatihan.id)) rincian.push('Tersimpan');

    return rincian.join(' · ');
  }

  // Isi dari database selalu lewat .text() supaya aman dari XSS
  function buatTombolPelatihan(pelatihan) {
    return $('<button type="button" class="butir">')
      .attr('data-id', pelatihan.id)
      .css('--w', pelatihan.warna)
      .append($('<span class="butir-nama">').text(pelatihan.nama))
      .append($('<span class="butir-rinci">').text(rincianSingkat(pelatihan)));
  }

  function muatPelatihan() {
    const awalBulan = moment(filter.bulan + '-01');
    const parameter = filter.cari
      ? { q: filter.cari }
      : {
          mulai: awalBulan.format(FORMAT_TANGGAL),
          selesai: awalBulan.clone().endOf('month').format(FORMAT_TANGGAL),
        };

    // Jawaban yang datang terlambat tidak boleh menimpa permintaan yang lebih baru
    const nomorIni = ++nomorPermintaan;

    simpanKeUrl();
    $('#jadwal').attr('aria-busy', 'true');

    $.getJSON('api/pelatihan.php', parameter)
      .done(function (respons) {
        if (nomorIni !== nomorPermintaan) return;
        daftarPelatihan = respons.data;
        tampilkanHasil();
      })
      .fail(function () {
        if (nomorIni !== nomorPermintaan) return;
        daftarPelatihan = [];
        $('#judul').text('Jadwal belum bisa dimuat');
        $('#linimasa, #kalender').prop('hidden', true);
        tampilkanPesan('Periksa koneksi, lalu coba lagi.', 'Muat ulang', muatPelatihan);
      })
      .always(function () {
        if (nomorIni === nomorPermintaan) $('#jadwal').removeAttr('aria-busy');
      });
  }

  function muatPilihanBulan() {
    const tahun = filter.bulan.slice(0, 4);
    const $bulan = $('#bulan').empty();

    $('#tahun').text(tahun);

    moment.monthsShort().forEach(function (nama, index) {
      const kode = `${tahun}-${String(index + 1).padStart(2, '0')}`;

      $('<button type="button">')
        .attr('data-bulan', kode)
        .toggleClass('kini-bulan', kode === bulanIni)
        .append($('<span>').text(nama))
        .append('<small>&nbsp;</small>')
        .appendTo($bulan);
    });
    tandaiPilihan();

    $.getJSON('api/ringkasan.php', { tahun }).done(function (respons) {
      if (tahun !== filter.bulan.slice(0, 4)) return;

      $bulan.children().each(function (index) {
        const jumlah = respons.data[index];
        $(this)
          .toggleClass('kosong', jumlah === 0)
          .attr('aria-label', `${moment.months(index)}, ${jumlah} pelatihan`)
          .find('small')
          .text(jumlah || '–');
      });
    });
  }

  function pindahBulan(bulan) {
    filter.bulan = bulan;
    filter.cari = '';
    $('#q').val('');
    muatPilihanBulan();
    muatPelatihan();
  }

  function geserTahun(jumlah) {
    pindahBulan(
      moment(filter.bulan + '-01')
        .add(jumlah, 'year')
        .format('YYYY-MM')
    );
  }

  function tandaiPilihan() {
    $('#bulan button').each(function () {
      const dipilih = !filter.cari && $(this).data('bulan') === filter.bulan;
      $(this).attr('aria-pressed', dipilih);
    });
    $('#tampilan button').each(function () {
      $(this).attr('aria-pressed', $(this).data('tampilan') === filter.tampilan);
    });
    $('[data-jenis]').each(function () {
      $(this).attr('aria-pressed', filter.jenis.includes(String($(this).data('jenis'))));
    });
    $('#penyelenggara').val(filter.penyelenggara);
  }

  function saring(daftar) {
    return daftar.filter(function (pelatihan) {
      const jenisCocok = !filter.jenis.length || filter.jenis.includes(String(pelatihan.jenis_id));
      const penyelenggaraCocok = !filter.penyelenggara || filter.penyelenggara === pelatihan.penyelenggara;
      return jenisCocok && penyelenggaraCocok;
    });
  }

  function tampilkanHasil() {
    const hasil = saring(daftarPelatihan);
    const pakaiKalender = !filter.cari && filter.tampilan === 'kalender';

    tandaiPilihan();
    tampilkanPesan('');
    $('#tampilan').prop('hidden', Boolean(filter.cari));
    $('#kalender').prop('hidden', !pakaiKalender || !hasil.length);
    $('#linimasa')
      .prop('hidden', pakaiKalender || !hasil.length)
      .empty();

    if (filter.cari) {
      $('#judul').text(`${hasil.length} hasil untuk “${filter.cari}” di semua tanggal`);
    } else {
      $('#judul').text(`${hasil.length} pelatihan pada ${moment(filter.bulan + '-01').format('MMMM YYYY')}`);
    }

    if (!hasil.length) {
      jelaskanHasilKosong();
    } else if (filter.cari) {
      gambarHasilPencarian(hasil);
    } else if (pakaiKalender) {
      gambarKalender(hasil);
    } else {
      gambarLinimasa(hasil);
    }
  }

  function tampilkanPesan(teks, labelTombol, aksi) {
    const $pesan = $('#pesan').empty().prop('hidden', !teks);
    if (!teks) return;

    $pesan.append($('<p>').text(teks));
    if (labelTombol) {
      $('<button type="button" class="tombol">').text(labelTombol).on('click', aksi).appendTo($pesan);
    }
  }

  function jelaskanHasilKosong() {
    if (daftarPelatihan.length) {
      tampilkanPesan('Tidak ada yang cocok dengan saringan ini.', 'Hapus saringan', hapusSaringan);
    } else if (filter.cari) {
      tampilkanPesan(
        'Coba kata yang lebih pendek, misalnya “kepemimpinan” atau “Boyolali”.',
        'Hapus pencarian',
        () => pindahBulan(filter.bulan)
      );
    } else {
      tampilkanPesan(
        'Belum ada pelatihan yang dijadwalkan pada bulan ini. ' +
          'Angka di bawah nama bulan menunjukkan bulan yang terisi.'
      );
    }
  }

  function hapusSaringan() {
    filter.jenis = [];
    filter.penyelenggara = '';
    simpanKeUrl();
    tampilkanHasil();
  }

  function gambarHasilPencarian(hasil) {
    const $daftar = $('<div class="daftar">').appendTo('#linimasa');

    hasil.forEach(function (pelatihan) {
      buatTombolPelatihan(pelatihan)
        .append($('<span class="butir-status">').text(teksStatus(pelatihan)))
        .appendTo($daftar);
    });
  }

  function gambarLinimasa(hasil) {
    const awalBulan = filter.bulan + '-01';
    const $lini = $('<div class="lini">').appendTo('#linimasa');

    gambarKepalaTanggal($lini);

    const mulaiBulanIni = hasil.filter((pelatihan) => pelatihan.mulai >= awalBulan);
    const lanjutan = hasil
      .filter((pelatihan) => pelatihan.mulai < awalBulan)
      .sort((a, b) => a.selesai.localeCompare(b.selesai));

    gambarKelompok($lini, 'Mulai bulan ini', mulaiBulanIni);
    gambarKelompok($lini, 'Lanjutan dari bulan sebelumnya', lanjutan);
  }

  function gambarKepalaTanggal($lini) {
    const awalBulan = moment(filter.bulan + '-01');
    const jumlahTanggal = awalBulan.daysInMonth();
    const $hari = $('<div class="lini-hari">');
    const warnaKolom = [];

    for (let tanggal = 1; tanggal <= jumlahTanggal; tanggal++) {
      const hari = awalBulan.clone().date(tanggal);
      const akhirPekan = hari.day() === 0 || hari.day() === 6;
      const sekarang = hari.format(FORMAT_TANGGAL) === hariIni;

      $('<span>')
        .text(tanggal)
        .toggleClass('libur', akhirPekan)
        .toggleClass('sekarang', sekarang)
        .toggleClass('jarang', tanggal !== 1 && tanggal % 5 !== 0)
        .appendTo($hari);

      let warna = 'transparent';
      if (akhirPekan) warna = 'var(--libur)';
      if (sekarang) warna = 'var(--sorot)';

      const kiri = ((tanggal - 1) / jumlahTanggal) * 100;
      const kanan = (tanggal / jumlahTanggal) * 100;
      warnaKolom.push(`${warna} ${kiri}% ${kanan}%`);
    }

    $lini[0].style.setProperty('--arsir', `linear-gradient(90deg, ${warnaKolom.join(', ')})`);
    $('<div class="lini-kepala" aria-hidden="true">').append('<span>', $hari).appendTo($lini);
  }

  function gambarKelompok($lini, judul, daftar) {
    if (!daftar.length) return;

    $('<h3>').text(`${judul} (${daftar.length})`).appendTo($lini);

    daftar.forEach(function (pelatihan) {
      const $jalur = $('<span class="jalur" aria-hidden="true">').append(buatBalok(pelatihan));

      buatTombolPelatihan(pelatihan)
        .addClass('baris')
        .toggleClass('usai', pelatihan.selesai < hariIni)
        .append($jalur)
        .appendTo($lini);
    });
  }

  function buatBalok(pelatihan) {
    const awalBulan = moment(filter.bulan + '-01');
    const jumlahTanggal = awalBulan.daysInMonth();
    const hariMulai = moment(pelatihan.mulai).diff(awalBulan, 'days');
    const hariSelesai = moment(pelatihan.selesai).diff(awalBulan, 'days') + 1;

    const kiri = Math.max(0, hariMulai);
    const kanan = Math.min(jumlahTanggal, hariSelesai);

    return $('<span class="balok">')
      .css({
        left: `${(kiri / jumlahTanggal) * 100}%`,
        width: `${((kanan - kiri) / jumlahTanggal) * 100}%`,
      })
      .toggleClass('dari-lalu', hariMulai < 0)
      .toggleClass('ke-depan', hariSelesai > jumlahTanggal);
  }

  function siapkanKalender() {
    $('#kalender').fullCalendar({
      locale: 'id',
      header: false,
      defaultView: 'month',
      defaultDate: filter.bulan + '-01',
      now: hariIni,
      height: 'auto',
      fixedWeekCount: false,
      showNonCurrentDates: false,
      eventLimit: 6,
      eventLimitText: (sisa) => (window.innerWidth > 760 ? `+${sisa} lagi` : `+${sisa}`),
      eventLimitClick: (sel) => bukaTanggal(sel.date.format(FORMAT_TANGGAL)),
      dayClick: (tanggal) => bukaTanggal(tanggal.format(FORMAT_TANGGAL)),
      eventRender: (acara, elemen) => {
        elemen.attr({ title: acara.title, href: '?id=' + acara.id });
      },
      eventClick: (acara) => {
        bukaDetail(acara.id);
        return false;
      },
    });
    kalenderSiap = true;
  }

  function gambarKalender(hasil) {
    if (!kalenderSiap) siapkanKalender();

    const acara = hasil.map((pelatihan) => ({
      id: pelatihan.id,
      title: pelatihan.nama,
      start: pelatihan.mulai,
      // FullCalendar tidak menghitung tanggal end, jadi ditambah sehari
      end: moment(pelatihan.selesai).add(1, 'day').format(FORMAT_TANGGAL),
      allDay: true,
      color: pelatihan.warna,
    }));

    const $kalender = $('#kalender');
    $kalender.fullCalendar('gotoDate', filter.bulan + '-01');
    $kalender.fullCalendar('removeEventSources');
    $kalender.fullCalendar('addEventSource', acara);
    $kalender.fullCalendar('render');
  }

  function bukaModal(judul, $isi, tombol = []) {
    $('#modal-judul').text(judul);
    $('#modal-isi').empty().append($isi);
    $('#modal-kaki').empty().append(tombol).prop('hidden', !tombol.length);
    $('#modal').modal('show');
  }

  function bukaDetail(id) {
    const pelatihan = daftarPelatihan.find((item) => String(item.id) === String(id));
    if (pelatihan) {
      tampilkanDetail(pelatihan);
      return;
    }

    $.getJSON('api/pelatihan.php', { id })
      .done((respons) => tampilkanDetail(respons.data[0]))
      .fail(function () {
        simpanKeUrl();
        bukaModal(
          'Pelatihan tidak ditemukan',
          $('<p>').text('Jadwal ini mungkin sudah dihapus atau tautannya salah.')
        );
      });
  }

  function tampilkanDetail(pelatihan) {
    const rincian = {
      Tanggal: `${formatRentang(pelatihan, 'MMMM')} (${jumlahHari(pelatihan)} hari)`,
      Status: teksStatus(pelatihan),
      Lokasi: pelatihan.lokasi || 'Belum ditentukan',
      Peserta: pelatihan.peserta ? `${pelatihan.peserta} orang` : 'Belum ditentukan',
      Penyelenggara: NAMA_PENYELENGGARA[pelatihan.penyelenggara],
      Jenis: pelatihan.jenis,
      Keterangan: pelatihan.keterangan,
    };

    const $rincian = $('<dl class="rinci">');
    Object.entries(rincian).forEach(function ([label, isi]) {
      if (isi) $rincian.append($('<dt>').text(label), $('<dd>').text(isi));
    });

    const $unduh = $('<a class="tombol">')
      .attr('href', 'api/ics.php?id=' + pelatihan.id)
      .text('Unduh .ics');

    simpanKeUrl(pelatihan.id);
    bukaModal(pelatihan.nama, $rincian, [
      buatTombolSalin(pelatihan.id),
      $unduh,
      buatTombolSimpan(String(pelatihan.id)),
    ]);
  }

  function buatTombolSalin(id) {
    const tautan = `${location.origin}${location.pathname}?id=${id}`;
    const salinManual = () => prompt('Salin tautan ini:', tautan);

    return $('<button type="button" class="tombol">')
      .text('Salin tautan')
      .on('click', function () {
        if (!navigator.clipboard) {
          salinManual();
          return;
        }
        navigator.clipboard.writeText(tautan).then(() => $(this).text('Tautan disalin'), salinManual);
      });
  }

  function buatTombolSimpan(id) {
    if (!sudahMasuk) {
      const tujuan = encodeURIComponent('index.php?id=' + id);
      return $('<a class="tombol utama">')
        .attr('href', 'masuk.php?lanjut=' + tujuan)
        .text('Masuk untuk menyimpan');
    }

    const label = () => (sudahDisimpan(id) ? 'Hapus dari jadwal saya' : 'Simpan ke jadwal saya');
    const $tombol = $('<button type="button" class="tombol utama">').text(label());

    $tombol.on('click', function () {
      const simpan = !sudahDisimpan(id);
      $tombol.prop('disabled', true);

      $.post('api/simpanan.php', { id, csrf, simpan: simpan ? 1 : 0 })
        .done(function () {
          idTersimpan = simpan ? [...idTersimpan, id] : idTersimpan.filter((item) => item !== id);
          $tombol.text(label());
          tampilkanHasil();
        })
        .fail(function (respons) {
          const sesiHabis = respons.status === 401 || respons.status === 403;
          $tombol.text(sesiHabis ? 'Sesi habis, muat ulang halaman' : 'Gagal, coba lagi');
        })
        .always(() => $tombol.prop('disabled', false));
    });

    return $tombol;
  }

  function bukaTanggal(tanggal) {
    $.getJSON('api/pelatihan.php', { mulai: tanggal, selesai: tanggal }).done(function (respons) {
      const $isi = respons.data.length
        ? $('<div class="daftar">').append(respons.data.map(buatTombolPelatihan))
        : $('<p>').text('Tidak ada pelatihan pada tanggal ini.');

      bukaModal(moment(tanggal).format('dddd, D MMMM YYYY'), $isi);
    });
  }

  $(document).on('click', '[data-id]', function () {
    bukaDetail($(this).data('id'));
  });

  $('[data-hari]').on('click', function () {
    bukaTanggal($(this).data('hari'));
  });

  $('#modal').on('hidden.bs.modal', () => simpanKeUrl());

  $('#bulan').on('click', 'button', function () {
    pindahBulan($(this).data('bulan'));
  });
  $('#tahun-mundur').on('click', () => geserTahun(-1));
  $('#tahun-maju').on('click', () => geserTahun(1));

  $('#tampilan').on('click', 'button', function () {
    filter.tampilan = $(this).data('tampilan');
    simpanKeUrl();
    tampilkanHasil();
  });

  $('[data-jenis]').on('click', function () {
    const id = String($(this).data('jenis'));

    if (filter.jenis.includes(id)) {
      filter.jenis = filter.jenis.filter((item) => item !== id);
    } else {
      filter.jenis.push(id);
    }
    simpanKeUrl();
    tampilkanHasil();
  });

  $('#penyelenggara').on('change', function () {
    filter.penyelenggara = this.value;
    simpanKeUrl();
    tampilkanHasil();
  });

  let jedaKetik;
  $('#q')
    .val(filter.cari)
    .on('input', function () {
      const kata = this.value.trim();

      clearTimeout(jedaKetik);
      jedaKetik = setTimeout(function () {
        if (kata === filter.cari) return;
        filter.cari = kata;
        muatPelatihan();
      }, 250);
    });

  const idDariUrl = new URLSearchParams(location.search).get('id');
  muatPilihanBulan();
  muatPelatihan();
  if (idDariUrl) bukaDetail(idDariUrl);
});
