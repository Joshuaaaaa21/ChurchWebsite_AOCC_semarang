/**
 * ============================================================================
 * AOCC Semarang — Centralized Frontend Content & Asset Configuration
 * Disinkronkan dari Figma: WEBSITE GEREJA GACORR (Final Design)
 * ============================================================================
 * Cara mengganti foto atau link YouTube:
 * - Ganti path file gambar di folder assets/images/...
 * - Untuk Sermon YouTube, cukup tempel link video YouTube spesifik
 *   (https://www.youtube.com/watch?v=... atau https://youtu.be/...) pada
 *   field `youtubeUrl` agar player embed otomatis aktif di pop-up.
 */
window.AOCC_SITE_CONFIG = {
  brand: {
    name: "AOCC Semarang",
    fullName: "GBT KAO Ngesrep (AOCC Semarang)",
    logo: "assets/images/brand/aocc-logo-raw.png",
    copyright: "© 2026 AOCC Semarang"
  },

  churchLocation: {
    title: "GBT KAO Ngesrep (AOCC Semarang)",
    address:
      "Jl. Prof. Soedarto Jl. Ngesrep Tim. No.50, Sumurboto, Kec. Banyumanik, Kota Semarang, Jawa Tengah 50269",
    city: "Semarang, Jawa Tengah",
    mapsUrl:
      "https://www.google.com/maps/search/?api=1&query=GBT+KAO+Ngesrep+AOCC+Semarang+Jl+Prof+Soedarto+No+50+Sumurboto+Banyumanik"
  },

  hero: {
    scriptTitle: "Welcome Home",
    subtitle:
      "Sebuah rumah untuk bertumbuh bersama. Kami menantikan Anda dan keluarga di setiap ibadah.",
    ctaLabel: "Daftar Sebagai Anggota",
    ctaHref: "#pendaftaran",
    backgroundImage: "assets/images/hero/hero-worship-bg.png",
    fallbackImage: "assets/images/hero/hero-placeholder.svg",
    backgroundAlt: "Suasana ibadah penyembahan di AOCC Semarang"
  },

  about: {
    lead:
      "Alfa-Omega Community Church (AOCC) Semarang adalah komunitas gereja yang percaya bahwa setiap orang layak mendapat tempat, dikasihi, dan dimuridkan. Dari anak-anak hingga lansia, kami bertumbuh bersama dalam firman dan kasih.",
    vision:
      "Menjadi gereja yang menghadirkan kasih Kristus dan membawa dampak bagi kota Semarang.",
    mission:
      "Memuridkan setiap generasi, membangun komunitas yang hangat, dan melayani dengan sukacita.",
    pastor: {
      caption: "Gembala : Pdt. Henoch Edi",
      photo: "assets/images/pastors/pdt-henoch-edi.png",
      fallbackImage: "assets/images/pastors/pastor-placeholder.svg",
      alt: "Gembala AOCC Semarang — Pdt. Henoch Edi"
    }
  },

  discoverPopups: {
    prinsip: {
      type: "table",
      title: "Nilai-Nilai Pelayanan GBT Ngesrep\n“Prinsip Pelayanan”",
      rows: [
        { label: "BIBLE", text: "Alkitab memegang otoritas tertinggi" },
        {
          label: "EXCELLENT",
          text: "Memberikan yang terbaik (Commitment, Integrity, Extra Ordinary)"
        },
        { label: "TEACHEABLE", text: "Bersedia untuk diajar dan belajar" },
        { label: "HEART", text: "Hati untuk Tuhan" },
        {
          label: "EXPERIENCING GOD",
          text: "Mengalami Tuhan dalam persekutuan pribadi"
        },
        { label: "LOVE", text: "Hidup dalam kasih (Forgive & Forget)" }
      ]
    },
    informasi: {
      type: "article",
      title: "Informasi AOCC",
      introBeforeBold:
        "Dalam perjalanan pelayanan, sebuah gereja membutuhkan fondasi yang kokoh agar setiap jemaat dan pelayan Tuhan dapat melangkah dalam satu visi yang sama. Melalui gerakan ",
      introBold: "AOCC (Alfa Omega Christian Community)",
      introAfterBold:
        ", GBT Ngesrep berkomitmen untuk menghadirkan komunitas Kristen yang tidak hanya bertumbuh secara jumlah, tetapi juga berakar kuat dalam pengenalan akan Tuhan.",
      listIntro:
        "Setiap gerak pelayanan di komunitas ini berlandaskan pada nilai-nilai inti yang disebut Prinsip Bethel, yang menjadi kompas bagi setiap pelayan dan jemaat:",
      bullets: [
        {
          lead: "Bible (Alkitab memegang otoritas tertinggi):",
          body: "Menjadikan Firman Tuhan sebagai dasar utama dalam setiap keputusan, pengajaran, dan langkah hidup."
        },
        {
          lead: "Excellent (Memberikan yang terbaik):",
          body: "Melayani Tuhan dan sesama dengan komitmen penuh, integritas tinggi, serta kualitas yang melampaui rata-rata (extra ordinary)."
        },
        {
          lead: "Teacheable (Bersedia untuk diajar dan belajar):",
          body: "Memiliki kerendahan hati untuk terus dibentuk, menerima masukan, dan bertumbuh secara rohani maupun karakter."
        },
        {
          lead: "Heart (Hati untuk Tuhan):",
          body: "Menjaga motivasi pelayanan tetap murni, yaitu melakukan segala sesuatu semata-mata untuk menyenangkan hati Tuhan."
        },
        {
          lead: "Experiencing God (Mengalami Tuhan dalam persekutuan pribadi):",
          body: "Membangun keintiman secara pribadi dengan Tuhan setiap hari sebagai sumber kekuatan dalam melayani."
        },
        {
          lead: "Love (Hidup dalam kasih):",
          body: "Mempraktikkan kasih Kristus secara nyata melalui kerelaan untuk mengampuni dan melupakan kesalahan (forgive & forget)."
        }
      ],
      closing:
        "AOCC bukan sekadar wadah kegiatan, melainkan keluarga rohani tempat setiap orang saling menguatkan dan diperlengkapi untuk menjadi berkat bagi lingkungan sekitar. Mari bersama-sama menghidupi nilai-nilai ini dan menjadi bagian dari gerakan Tuhan yang membawa dampak nyata."
    },
    gerakan: {
      type: "table",
      title: "Gereja Yang Digerakkan Dengan Tujuan",
      labelWidth: "150px",
      rows: [
        {
          label: "Pemuridan",
          text: '“Mengajar mereka untuk melakukan segala sesuatu yang telah Kuperintahkan kepadamu.” (Mat. 28:20)'
        },
        {
          label: "Penginjilan",
          text: '“Pergilah dan jadikanlah semua bangsa murid-Ku” (Mat. 28:19)'
        },
        {
          label: "Persekutuan",
          text: '“Membaptis mereka di dalam nama Bapa dan Putra dan Roh Kudus” (Mat. 28:19)'
        },
        {
          label: "Pelayanan",
          text: '“Kasihilah sesamamu manusia seperti dirimu sendiri” (Mat. 22:39)'
        },
        {
          label: "Penyembahan",
          text: '“Kasihilah Tuhan, Allahmu, dengan segenap hatimu dan dengan segenap jiwamu dan dengan segenap akal budimu” (Mat. 22:37)'
        }
      ]
    },
    narahubung: {
      type: "contact",
      title: "Hubungi Narahubung",
      sectionLabel: "KONTAK KAMI"
    },
    medsos: {
      type: "social",
      title: "Media Sosial",
      sectionLabel: "MEDIA SOSIAL"
    }
  },

  services: {
    kids: {
      index: "01",
      title: "Tabernacle Kids",
      categoryUpper: "TABERNACLE KIDS",
      ageLabel: "Usia 3–12 tahun",
      day: "Minggu",
      time: "09.00",
      location: "Ruang Kids",
      sessions: [
        {
          name: "Ibadah Tabernacle Kids",
          day: "Minggu",
          time: "09:00",
          room: "Ruang Serbaguna"
        }
      ]
    },
    teens: {
      index: "02",
      title: "Teens Community",
      categoryUpper: "TEENS COMMUNITY",
      ageLabel: "Usia 13–17 tahun",
      day: "Sabtu",
      time: "16.00",
      location: "Ruang Teens",
      sessions: [
        {
          name: "Ibadah Teens Community",
          day: "Sabtu",
          time: "16:00",
          room: "Ruang Teens"
        }
      ]
    },
    youth: {
      index: "03",
      title: "Youth Service",
      categoryUpper: "YOUTH SERVICE",
      ageLabel: "Usia 18–30 tahun",
      day: "Sabtu",
      time: "17.00",
      location: "Ruang Serbaguna",
      sessions: [
        {
          name: "Ibadah Youth Service",
          day: "Sabtu",
          time: "17:00",
          room: "Ruang Serbaguna"
        }
      ]
    },
    raya: {
      index: "04",
      title: "Ibadah Raya",
      categoryUpper: "IBADAH RAYA",
      ageLabel: "Umum",
      day: "Minggu",
      time: "06.30, 09.00 & 17.00",
      location: "Ruang Ibadah",
      sessions: [
        {
          name: "Ibadah Raya 1",
          day: "Minggu",
          time: "06:30",
          room: "Ruang Ibadah Utama"
        },
        {
          name: "Ibadah Raya 2",
          day: "Minggu",
          time: "09:00",
          room: "Ruang Ibadah Utama"
        },
        {
          name: "Ibadah Raya 3",
          day: "Minggu",
          time: "17:00",
          room: "Ruang Ibadah Utama"
        }
      ]
    },
    pria: {
      index: "05",
      title: "Kaum Pria",
      categoryUpper: "IBADAH KAUM PRIA",
      ageLabel: "Persekutuan pria",
      day: "Jumat",
      time: "16.00",
      location: "-",
      sessions: [
        {
          name: "Persekutuan Kaum Pria",
          day: "Jumat",
          time: "16:00",
          room: "Informasi Menyusul"
        }
      ]
    },
    wanita: {
      index: "06",
      title: "Kaum Wanita",
      categoryUpper: "IBADAH KAUM WANITA",
      ageLabel: "Persekutuan wanita",
      day: "Sabtu",
      time: "17.00",
      location: "-",
      sessions: [
        {
          name: "Persekutuan Kaum Wanita",
          day: "Sabtu",
          time: "17:00",
          room: "Informasi Menyusul"
        }
      ]
    }
  },

  growthGroups: [
    {
      key: "youth",
      num: "01",
      title: "Youth",
      description:
        "Komunitas bagi generasi muda untuk bertumbuh bersama dalam iman, berkarya dengan sepenuh hati, dan membangun persahabatan yang tulus di dalam Kristus",
      images: [
        {
          src: "assets/images/growth/youth.png",
          alt: "Komunitas Youth AOCC Semarang"
        },
        {
          src: "assets/images/events/event-2-worship-night.png",
          alt: "Suasana pujian dan penyembahan Youth AOCC Semarang"
        },
        {
          src: "assets/images/events/event-3-spirit-link.png",
          alt: "Persekutuan kelompok kecil generasi muda AOCC"
        },
        {
          src: "assets/images/events/event-4-yes-project.png",
          alt: "Pelayanan bersama komunitas Youth AOCC"
        }
      ]
    },
    {
      key: "profesional-muda",
      num: "02",
      title: "Profesional Muda",
      description:
        "Ruang bertumbuh dalam iman dan integritas di tengah kesibukan karier, tuntutan profesional, serta panggilan kerja sehari-hari di dalam Kristus, agar setiap langkah menjadi kesaksian yang hidup.",
      images: [
        {
          src: "assets/images/growth/profesional-muda.png",
          alt: "Komunitas Profesional Muda AOCC Semarang"
        },
        {
          src: "assets/images/events/event-1-pendalaman-alkitab.png",
          alt: "Diskusi firman bersama Profesional Muda AOCC"
        },
        {
          src: "assets/images/growth/keluarga.png",
          alt: "Persekutuan komunitas AOCC Semarang"
        },
        {
          src: "assets/images/events/event-3-spirit-link.png",
          alt: "Berdoa dan bertumbuh bersama di AOCC"
        }
      ]
    },
    {
      key: "keluarga",
      num: "03",
      title: "Keluarga",
      description:
        "Keluarga yang berakar di dalam Kristus, saling mengasihi dengan tulus, saling menopang di setiap musim kehidupan, serta bertumbuh dalam kasih karunia dan menjadi kesaksian hidup bagi sesama.",
      images: [
        {
          src: "assets/images/growth/keluarga.png",
          alt: "Komunitas Keluarga AOCC Semarang"
        },
        {
          src: "assets/images/events/event-1-pendalaman-alkitab.png",
          alt: "Pendalaman Alkitab keluarga AOCC Semarang"
        },
        {
          src: "assets/images/events/event-4-yes-project.png",
          alt: "Pelayanan kasih keluarga AOCC Semarang"
        },
        {
          src: "assets/images/growth/profesional-muda.png",
          alt: "Saat teduh dan firman bersama keluarga"
        }
      ]
    }
  ],

  sermons: [
    {
      title: "Hidup yang Berpusat pada Kasih",
      cardTitleLines: ["Hidup yang Berpusat", "pada Kasih"],
      speaker: "Pdt. Henoch Edi",
      dateLabel: "8 Nov 2026",
      fullDateLabel: "8 November 2026",
      timeLabel: "17:00",
      summary:
        "Kasih dalam kekristenan bukan sekadar perasaan hangat atau emosi sesaat, melainkan keputusan dan tindakan yang berakar pada kasih Kristus yang terlebih dahulu mengasihi kita (1 Yohanes 4:19). Ketika kasih menjadi pusat kehidupan, cara kita memandang Tuhan, diri sendiri, dan sesama ikut diubahkan.",
      // Tempel link video YouTube spesifik di sini agar video embed aktif di pop-up
      youtubeUrl: "https://www.youtube.com/@AOCCSemarang",
      thumbnail: "assets/images/sermons/sermon-1-raja-berhati-hamba.png",
      fallbackImage: "assets/images/sermons/sermon-1-placeholder.svg",
      thumbnailAlt: "Sermon Raja Berhati Hamba — Hidup yang Berpusat pada Kasih"
    },
    {
      title: "Iman di Tengah Badai",
      cardTitleLines: ["Iman di Tengah", "Badai"],
      speaker: "Pdt. Henoch Edi",
      dateLabel: "1 Nov 2026",
      fullDateLabel: "1 November 2026",
      timeLabel: "19:00",
      summary:
        "Di tengah tantangan dan ketidakpastian hidup, doa dan iman kepada Kristus menjadi jangkar yang kokoh. Tuhan tidak pernah meninggalkan umat-Nya saat badai menerpa; Ia hadir membawa damai sejahtera dan kekuatan baru setiap hari.",
      youtubeUrl: "https://www.youtube.com/@AOCCSemarang",
      thumbnail: "assets/images/sermons/sermon-2-kekuatan-doa.png",
      fallbackImage: "assets/images/sermons/sermon-2-placeholder.svg",
      thumbnailAlt: "Sermon Kekuatan Dahsyat Sebuah Doa — Iman di Tengah Badai"
    },
    {
      title: "Rumah yang Dibangun di Atas Batu",
      cardTitleLines: ["Rumah yang Dibangun", "di Atas Batu"],
      speaker: "Pdt. Henoch Edi",
      dateLabel: "26 Okt 2026",
      fullDateLabel: "26 Oktober 2026",
      timeLabel: "17:00",
      summary:
        "Memilih kehidupan berarti membangun fondasi hidup dan keluarga di atas ketaatan pada Firman Tuhan (Ulangan 30:19). Saat kita mendengar dan melakukan firman-Nya, kehidupan kita akan tetap teguh berdiri.",
      youtubeUrl: "https://www.youtube.com/@AOCCSemarang",
      thumbnail: "assets/images/sermons/sermon-3-pilihlah-kehidupan.png",
      fallbackImage: "assets/images/sermons/sermon-3-placeholder.svg",
      thumbnailAlt: "Sermon Pilihlah Kehidupan — Rumah yang Dibangun di Atas Batu"
    }
  ],

  events: [
    {
      day: "21",
      month: "NOV",
      title: "Pendalaman Alkitab",
      summary: "Belajar firman secara mendalam bersama komunitas kecil.",
      fullDescription:
        "Belajar firman secara mendalam bersama komunitas kecil yang saling menguatkan, mendoakan, dan menolong kita menerapkan kebenaran Tuhan dalam keseharian.",
      location: "Online",
      time: "19.00 WIB",
      thumbnail: "assets/images/events/event-1-pendalaman-alkitab.png",
      fallbackImage: "assets/images/events/event-1-placeholder.svg",
      thumbnailAlt: "Acara Pendalaman Alkitab AOCC Semarang",
      ctaText: "Daftar Sebagai Anggota AOCC Semarang",
      ctaHref: "#pendaftaran"
    },
    {
      day: "28",
      month: "NOV",
      title: "Worship Night",
      summary: "Satu malam penuh penyembahan dan doa bersama.",
      fullDescription:
        "Satu malam penuh penyembahan dan doa bersama untuk masuk lebih dalam ke hadirat Tuhan, menaikkan syafaat, dan mengalami pemulihan rohani.",
      location: "Ruang Ibadah Utama",
      time: "19.00 WIB",
      thumbnail: "assets/images/events/event-2-worship-night.png",
      fallbackImage: "assets/images/events/event-2-placeholder.svg",
      thumbnailAlt: "Acara Worship Night AOCC Semarang",
      ctaText: "Daftar Sebagai Anggota AOCC Semarang",
      ctaHref: "#pendaftaran"
    },
    {
      day: "05",
      month: "DES",
      title: "Spirit Link",
      summary: "Pertemuan yang dipimpin Roh untuk generasi muda.",
      fullDescription:
        "Pertemuan yang dipimpin Roh untuk generasi muda agar mereka bertumbuh dalam iman, menemukan panggilan hidup, dan berjalan dalam kehendak Tuhan.",
      location: "Ruang Serbaguna",
      time: "19.00 WIB",
      thumbnail: "assets/images/events/event-3-spirit-link.png",
      fallbackImage: "assets/images/events/event-3-placeholder.svg",
      thumbnailAlt: "Acara Spirit Link AOCC Semarang",
      ctaText: "Daftar Sebagai Anggota AOCC Semarang",
      ctaHref: "#pendaftaran"
    },
    {
      day: "12",
      month: "DES",
      title: "YES Project",
      summary: "Pendaftaran pelayan gereja dengan kegerakan hati",
      fullDescription:
        "Pendaftaran pelayan gereja, membuka kesempatan bagi setiap jemaat untuk melayani dengan kasih Kristus, menjangkau sesama, dan membawa berkat nyata.",
      location: "Ruang Serbaguna",
      time: "19.00 WIB",
      thumbnail: "assets/images/events/event-4-yes-project.png",
      fallbackImage: "assets/images/events/event-4-placeholder.svg",
      thumbnailAlt: "Acara YES Project AOCC Semarang",
      ctaText: "Daftar Sebagai Anggota AOCC Semarang",
      ctaHref: "#pendaftaran"
    }
  ],

  contact: {
    phoneDisplay: "082226604645",
    phoneHref: "https://wa.me/6282226604645",
    email: "gbtngesrep@gmail.com",
    youtubeChannelUrl: "https://www.youtube.com/@AOCCSemarang",
    socialLinks: [
      {
        platform: "youtube",
        iconSrc: "assets/icons/youtube.svg",
        label: "AOCC Semarang",
        url: "https://www.youtube.com/@AOCCSemarang"
      },
      {
        platform: "instagram",
        iconSrc: "assets/icons/instagram.png",
        label: "aoccsemarang",
        url: "https://www.instagram.com/aoccsemarang"
      },
      {
        platform: "instagram",
        iconSrc: "assets/icons/instagram.png",
        label: "youthservicekaon",
        url: "https://www.instagram.com/youthservicekaon"
      },
      {
        platform: "instagram",
        iconSrc: "assets/icons/instagram.png",
        label: "teenscommunitykaon",
        url: "https://www.instagram.com/teenscommunitykaon"
      },
      {
        platform: "instagram",
        iconSrc: "assets/icons/instagram.png",
        label: "hosannaministry",
        url: "https://www.instagram.com/hosannaministry"
      }
    ]
  }
};
