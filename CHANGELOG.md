# Changelog

Semua perubahan penting pada `ceplok-ui/design-kit-livewire` dicatat di sini.
Formatnya mengikuti [Keep a Changelog](https://keepachangelog.com/id-ID/1.1.0/)
dan versinya mengikuti [Semantic Versioning](https://semver.org/lang/id/).

## [Unreleased]

## [0.2.0] - 2026-12-03

### Ditambahkan

- `table`: kunci kolom `max-width`, mis. diisi lebar kolom dari desain
  (`'16rem'`), sama dengan `maxWidth` di kit React. Teks yang lebih panjang
  turun baris, paling banyak 2 baris, lalu dipotong "…". Teks lengkapnya
  disalin ke `title` bila isinya teks biasa, jadi muncul saat kursor
  diarahkan. Tidak berlaku untuk kolom `actions`, `image`, dan `file`.
- `table-of-contents`: menambahkan layout `collapsible` setara kit React,
  berupa trigger dengan daftar inline tanpa dialog.
- `navbar`: menyelaraskan dukungan `table-of-contents` khusus Back Office,
  tema `primary` untuk action `signUp`, metrik trigger mobile/notifikasi,
  override tema eksplisit, border Search pada tema gelap, pemulihan fokus saat
  alokasi menu desktop berubah, dan deteksi kapasitas overflow dengan kit React.
- `breadcrumb`: label dibatasi 12 karakter di mobile dan 17 di desktop
  (`lg`), dengan label lengkap di `title` dan `aria-label`. Bila lebih dari
  dua level tidak muat, plugin Alpine `ceplokBreadcrumb` meringkas level
  tengah menjadi "…" (`aria-label="Menu tersembunyi: …"`) dan
  mempertahankan item pertama serta halaman aktif. Kelas layout
  (`min-w-0`, `max-w-full`, `shrink-0`, `whitespace-nowrap`) dan perataan
  ikon item non-tautan ikut disamakan, setara kit React.
- Navbar mengadopsi kontrak React untuk platform Front Office dan Back Office:
  brand consumer-owned, destination/disclosure native, Search, notification,
  guest/account identity, Dropdown desktop, Sidebar navigation mobile, Drawer
  Navbar Back Office, state mobile terikat, Dark Mode, Playground, dan docs.
- Docs `popover`: menambahkan preview statis untuk empat posisi, contoh kode,
  dan section integrasi state `wire:model`/`wire:open-change` dengan Livewire.
- `clipboard`: nilai hanya-baca dengan variant default dan segmented, preset
  desktop/mobile, label, helper, prefix visual, disabled, tema ambient,
  feedback aksesibel, event `copy-success`/`copy-error`, Playground, dan docs,
  setara kit React.
- `avatar`: prop `name` untuk accessible name dan inisial otomatis, serta
  `fallback` `initials`, `female`, atau `male` dengan ilustrasi profil terang
  dan gelap, setara kit React.
- `list-view`: prop `action-disabled` pada varian simple menyembunyikan tombol
  aksi dan memindahkan `action-href`, `action-wire-click`, `action-click`,
  serta `action-attributes` ke seluruh kartu pada desktop maupun mobile.
- `list-view`: prop `interactive-feedback` mengatur feedback border, shadow,
  dan scale tanpa mengubah kemampuan kartu untuk diklik.
- `sidebar`: kunci `attributes` pada `user` meneruskan atribut ke area
  profil, mis. `['wire:click' => 'bukaProfil']`, padanan `user.onClick` di
  kit React.
- `table` otomatis `compact` di mobile, sama dengan kit React: bila lebar
  tabel di bawah 640px, tabel memakai rupa `compact` apa pun nilai `size`.
  Yang diukur lebar tabel, bukan lebar layar. Di kit Livewire ini diatur
  container query (`@max-[638px]:`), bukan render ulang.
- `table-image`: prop `caption-class` (khusus Livewire) membungkus caption di
  bawah gambar kecil dengan `<span>` berkelas itu.
- `table` punya prop `dark-mode`, sama dengan kit React. Prop ini memasang
  `data-theme="dark"` di tabel.
  - Toolbar berlatar gray-800, header gray-600, footer gray-700.
  - Baris gray-700. Dengan `striped`, baris mulai dari gray-700 lalu gray-800.
  - Di bawah 640px toolbar, baris, dan footer gray-800; header tetap gray-600.
    Penandanya `data-table-mobile`, dipasang plugin Alpine setelah lebar tabel
    diukur.
  - Pagination, tombol Filter, dan Dropdown ikut gelap.
- Token baru `--color-table-*` (disalin dari kit React). Semua warna Table kini
  dari token ini, dengan nilai terang dan gelap. Timpa di CSS project bila
  perlu, mis. `[data-theme='dark'] { --color-table-toolbar: #1f2a37; }`.
- `button` punya prop `dark-mode` untuk permukaan gelap, sama dengan kit React:
  filled menjadi gray-50 dengan teks gray-700; outline bergaris gray-50 (tone
  light) atau gray-500 (tone dark).
- Badge dan Button theme `gray` di sel `table` ber-`dark-mode` ikut gelap tanpa
  perlu diberi `dark-mode` sendiri. `dark-mode` yang diisi langsung tetap
  menang, termasuk `false`. Berbeda dari React: tombol di slot `actions`
  dirender Blade sebelum badan Table, jadi tombol gray di toolbar perlu
  `dark-mode` sendiri.
- `drawer`: panel off-canvas berbasis `<dialog>`, setara `Drawer` di kit
  React. Menu disusun lewat `items`, dengan submenu di kunci `children`;
  posisi empat sisi, ukuran `s` hingga `full`, `dark-mode`, `wire:model`,
  serta event `close`. Subitem dengan `href` berupa tautan dan tanpa `href`
  berupa tombol; subitem nonaktif tidak punya tujuan tautan dan memakai
  `aria-disabled`.
- `sidebar`: group menu, submenu, logo/mark ringkas, profil pengguna,
  separator, `dark-mode`, dan event `collapse` untuk integrasi state Livewire.
  Submenu yang aktif selalu terbuka; saat Sidebar ringkas, parent submenu
  hanya membuka Sidebar bila event `collapse` didengarkan.
- `list-view` simple dan article: ukuran responsif, metadata, ikon, dekorasi,
  badge, aksi, `dark-mode`, dan `action-wire-click` agar tombol aksi item
  dapat dikendalikan Livewire tanpa membuat seluruh kartu dapat diklik.
- `timeline`: riwayat kejadian berurutan dengan avatar di sepanjang satu
  garis, setara `Timeline` di kit React. `platform` `desktop` atau `mobile`,
  `size` `large` atau `small`, `labels`, dan `dark-mode`. Tiap item memuat
  `name`, `role`, `time`, `elapsed`, `description`, `details`, `attachments`
  (dengan `href`, `target`, dan `download`), `status`, `avatar`, dan
  `initials`. `time` menerima string waktu ISO 8601 dengan jam atau
  `DateTimeInterface`, dan selalu ditulis dengan format desain, mis.
  `01 Jan 2026 · 09:05`, di zona waktu nilainya; singkatan bulannya diganti
  lewat `labels['months']`. Avatar dan status memakai `<x-ceplok::avatar>`
  dan `<x-ceplok::badge>`; kunci `attributes` pada status diteruskan ke
  Badge, mis. `['wire:dismiss' => 'tutupStatus(2)']`.
- `table-of-contents` setara `TableOfContents` di kit React: daftar isi "On
  this page" 208px dengan scroll-spy, garis brand 2px yang meluncur ke entri
  aktif, `max-height` yang mengikuti entri aktif, `scroll-container`
  (selector wadah gulir), `anchor`, `get-href`, `active-id`, dan
  `dark-mode`. `wire:model` mengikat id entri aktif, dengan event
  `active-change` dan `item-click`. Judul disembunyikan dengan
  `:title="false"` (padanan `title={null}`).
  - `layout` `auto` (bawaan), `list`, atau `drawer`. Dengan `auto`, layar
    1024px ke atas menampilkan daftar 12px, dan layar yang lebih sempit
    menampilkan tombol berisi bagian aktif yang membuka Drawer dari kanan
    dengan entri 14px dan baris 40px. Drawer-nya `<x-ceplok::drawer>`;
    klik entri menutup Drawer dulu, baru berpindah ke bagiannya.
  - `drawer-contained`: Drawer berupa panel di dalam pembungkus `relative`
    terdekat, bukan `<dialog>` yang menutupi layar, untuk pratinjau di
    dalam bingkai. Escape dan klik latar menutupnya, dan fokus kembali ke
    tombol pembukanya.
  - Berbeda dari React, daftar di Drawer selalu dirender, tidak menunggu
    Drawer pertama kali dibuka, supaya markup dari server sama di setiap
    render Livewire.
- `button`: prop `wire-click` memasang `wire:click` dan menonaktifkan tombol
  selama aksi itu berjalan (`wire:loading.attr="disabled"` dengan
  `wire:target` yang sama).
- Token ketebalan huruf `--font-weight-*` (`thin` 100 sampai `black` 900)
  yang dipakai utility `font-thin` sampai `font-black`.
- Token komponen `--color-toc-surface`, `--color-timeline-*`, dan
  `--color-text-area-frame`, yang dipakai komponennya masing-masing.
- Token `--color-dropdown-*`, `--shadow-dropdown`, `--color-popover-*`,
  `--color-avatar-*`, `--avatar-profile-*-display`, dan `--color-clipboard-*`,
  disalin dari kit React. Komponen Livewire belum memakainya, tetapi semuanya
  sudah tersedia di `:root` untuk aplikasi pemakai.
- Plugin Alpine `ceplokDrawer`, `ceplokSidebar`, `ceplokSidebarSubmenu`, dan
  `ceplokTableOfContents`, juga diekspor bernama dari `resources/js/index.js`.

### Diubah

- **Memutus kompatibilitas:** validasi baru menolak pemakaian yang
  sebelumnya diterima:
  - `modal` wajib punya nama aksesibel lewat `title`, `aria-label`, atau
    `aria-labelledby`; variant `popup` tidak memakai `title`.
  - `modal` menolak listener `close` dan `cancel` milik consumer, karena
    lifecycle `<dialog>` dikelola Modal.
  - Slot `trigger` pada `modal`, `dropdown`, dan `popover` menolak `href`
    dan `as="anchor"`; trigger selalu native `<button>`.
  - `dropdown` wajib punya tepat satu sumber isi (`items`, `groups`, atau
    slot bawaan), dan `content-label` wajib diisi bila item memakai
    `selected`.
- **Memutus kompatibilitas:** prop pembeda Front Office dan Back Office pada
  `navbar` berganti dari `platform` menjadi `navbar-type`, mengikuti perubahan
  `navbarType` pada kit React. Nama `platform` tetap dipakai komponen yang
  memilih preset ukuran, seperti Search.
- `popover`: trigger Button kit dan `raw` kini sama-sama memperoleh
  `type="button"` secara eksplisit ketika consumer tidak menentukan type,
  sementara type eksplisit tetap dipertahankan.
- `dropdown`: atribut Popover dan ARIA pada trigger kini selalu dikelola
  komponen, sementara `type` eksplisit tetap dihormati dan trigger tanpa type
  tetap memakai `button`. Posisi panel diperbarui langsung saat scroll,
  listener global dibersihkan ketika komponen dihancurkan, dan fokus listbox
  dipertahankan ketika Livewire mengganti item yang sedang aktif. Semantik
  `content-label` untuk konten kustom tetap memakai `role="group"`, setara kit
  React terbaru.
- Token disinkronkan dengan kit React: menambah `--color-upload-empty-surface`
  serta token `card-*`, `footer-*`, dan `table-*`.
- `sidebar`: avatar profil kini memakai komponen `avatar`, seperti kit React:
  ukuran 32px (sebelumnya 36px), inisial dua huruf dari nama, dan token
  `avatar-surface`/`avatar-content`.
- `drawer`: **mengklik item atau sub-item tidak lagi menutup Drawer** dan
  event `drawer-navigate` dihapus, seperti kit React. Pasang aksinya lewat
  `attributes`, mis. `['wire:click' => "buka('laporan')", 'x-on:click' =>
  'close()']`. Item nonaktif tidak meneruskan `attributes`-nya.
- `list-view`: item simple yang punya klik sendiri (`wire:click`,
  `x-on:click`, termasuk modifier-nya) tanpa `href` kini dirender sebagai
  `<button type="button">`, seperti kit React, sehingga bisa dipakai lewat
  keyboard. Bila tombol aksinya tampil, item tetap `<article>` karena tombol
  bersarang tidak sah di HTML. Article dengan klik sendiri kini juga
  mendapat kursor pointer dan efek hover.
- `drawer`: warna mengikuti kit React: hover theme gray `bg-gray-100/70`,
  sub-item aktif `bg-blue-50/70`/`bg-purple-50/70` (dark: hover
  `bg-gray-600`), dan badge tidak lagi ikut warna ikon (hanya chevron).
- `sidebar`: lebar 280px/72px kini lewat kelas `w-[280px]`/`w-[72px]`,
  bukan `style` inline, sehingga bisa ditimpa `class` seperti di React.
  Navigasi kini selalu dirender, jadi `footer` tetap di dasar meski menu
  kosong.
- `button`: di dark mode, `theme` di luar enam bawaan tidak lagi error atau
  berubah menjadi primary. Filled jatuh ke tombol putih dan outline tetap
  putih, setara kit React. Di light mode `theme` tetap divalidasi.
- `list-view`: `action-disabled` selalu menyembunyikan tombol aksi, juga
  ketika item punya `href` sendiri, setara kit React. Sebelumnya tombolnya
  tetap tampil dalam keadaan nonaktif.
- `search` berkategori: trigger kategori memakai padding kiri/kanan 10px dan
  jarak 10px antara label dan chevron, baik reguler maupun compact. Label
  compact dipotong setelah 10 karakter (sebelumnya 12), setara kit React.
- `pagination`: palet dark mode mengikuti React staging: surface dan border
  gray-700/gray-600, active default gray-600, primary-900, dan purple-900.
- `drawer`: item dengan submenu kini selalu menjadi disclosure button,
  mewarisi state aktif anak, dan memiliki `aria-expanded`, `aria-controls`,
  `hidden`, serta `aria-current` yang sesuai.
- Docs `drawer`, `list-view`, dan `pagination` kini mendukung mode gelap pada
  preview, Playground, contoh Livewire, dan tabel Properties.
- Docs `breadcrumb` dan `sidebar` kini mengikuti switch mode gelap global;
  preview biasa, Playground, cuplikan kode, serta contoh Livewire memulai dari
  mode docs yang aktif.
- Section `Dark mode` pada docs Button, Drawer, List View, Pagination,
  Breadcrumb, Sidebar, Search, dan Upload sekarang selalu memperagakan palet
  gelap, meskipun situs dokumentasi sedang memakai mode gelap.
- Label pengaturan mode pada Playground Button, Drawer, List View, Pagination,
  Breadcrumb, Sidebar, Search, dan Upload diseragamkan menjadi `Tampilan` dan
  `Pilih tampilan`.
- `button`: `dark-mode` kini mengikuti refactor React staging. Filled dengan
  theme memakai palet gelap theme tersebut, filled tanpa theme memakai
  fallback putih, dan seluruh outline dark memakai warna putih. Prop `tone`
  tetap diterima sebagai alias transisi untuk kompatibilitas.
- `search`: dark mode dan ukuran varian berkategori diselaraskan dengan kit
  React staging. Field polos kini gray-700; kategori reguler dikunci 113px
  dengan tombol 42x37px, sedangkan kategori compact 128px dengan tombol
  37x37px. Search berkategori compact kini tetap menampilkan tombol bawaan.
- `upload`: state dark mode varian default mengikuti desain terbaru: field
  kosong memakai token `--color-upload-empty-surface` (`#1F2A37`, bisa
  ditimpa consumer), field terisi gray-700, garis tombol mengikuti warna
  aplikasi, dan teks tombol Remove gray-400. Seluruh ukurannya tetap.
- Modal diselaraskan dengan kontrak React: `actions` ber-role secondary,
  primary, dan danger, ikon Popup bawaan yang dapat diganti atau disembunyikan,
  boundary `dark-mode`, DarkDocs, Playground, serta dokumentasi Aksi Footer,
  State Modal, dan Dark Mode. Slot `footer` tetap tersedia sebagai override.
- Dropdown diselaraskan dengan kontrak V2 React: positioning viewport dengan
  `align`, kebijakan `close-on-select`, event `dropdown-close`, item navigasi
  `target`/`rel`/`current`, pemulihan fokus, token warna semantik, dan
  `shadow-dropdown`. Select, Search, dan Table telah dimigrasikan ke
  positioning V2 dan prop legacy `attached` dihapus agar API selaras
  dengan React.
- Kontrak tema `clipboard` diperjelas: prop `dark-mode` tetap menjadi API resmi
  untuk mengaktifkan palet gelap secara lokal. Tanpa prop tersebut, Clipboard
  mengikuti scope ambient `data-theme`, setara kit React. Tombol aksi memakai
  primary-800 dengan hover primary-700 pada tema gelap, sama seperti Button
  bertema `primary`.
- `clipboard` kini mewajibkan `value` dan nama aksesibel melalui `label`,
  `aria-label`, atau `aria-labelledby`; docs, Playground, dan contoh Livewire
  diselaraskan dengan kontrak terbaru kit React.
- `avatar` kini memakai token `avatar-surface` dan `avatar-content`, sehingga
  mengikuti scope ambient `data-theme`; prop `dark-mode` tetap tersedia sebagai
  alias deprecated untuk kompatibilitas.
- README `spinner` kini mendokumentasikan ukuran 50px/100px, atribut SVG yang
  diteruskan, reduced motion, serta pola aksesibel standalone dan bersama teks
  loading, setara README kit React.
- `badge` mengikuti ukuran desain, sama dengan kit React: `sm` kini tinggi
  22px (sebelumnya 24px) dan `lg` 25px (sebelumnya 28px). Jarak ikon ke teks
  jadi 4px, dan ikon `lg` jadi 18px. Badge di tata letak yang ukurannya
  dikunci bisa sedikit bergeser.
- `sidebar`: pendengar event `collapse`, mis. `wire:collapse`, kini sudah
  menampilkan tombol collapse dalam keadaan aktif, seperti `onCollapse` di
  kit React. Tanpa pendengar, `show-collapse-button` tetap menampilkannya
  nonaktif.
- Docs Button, Pagination, Breadcrumb, Search, Upload, Sidebar, Drawer, dan
  List View diselaraskan dengan docs kit React staging: kalimat lead,
  deskripsi ukuran, catatan dark mode, cuplikan kode, dan tabel Properties
  (mis. baris `wire-click` Button; `pin-attributes`, `target`/`rel`,
  `content`, dan `as` List View; tiga tabel Drawer). Urutan section tetap.
- Docs Drawer: preview Variants dan Dark mode kini memakai
  `<x-ceplok::drawer preview>` sungguhan, bukan markup tiruan; blok `<style>`
  penimpa dan kode mati dihapus; section Livewire memakai Drawer preview
  yang diikat `wire:model.live` dan diberi cuplikan kode. Seperti preview
  React, tombol X pada preview Drawer Terbuka hanya tampilan (kliknya
  dihentikan di pembungkus docs, komponen tidak diubah).
- Docs Sidebar: hack `x-init`/`x-on:click.capture` pada preview dihapus,
  kotak preview memakai `overflow-y-hidden` seperti React, section Dark
  mode selalu gelap dengan cuplikan kodenya, dan section Livewire memakai
  `attributes` per item serta diberi cuplikan kode. Scrollbar navigasi di
  kartu preview (`.sidebar-component-preview`) kini tipis seperti docs
  React; sebelumnya selebar bawaan Windows karena kotak preview mewariskan
  `scrollbar-color`.
- Playground Drawer, Sidebar, dan List View mengikuti React: sorotan menu
  aktif berpindah saat diklik (Drawer), cuplikan Penggunaan Sidebar memakai
  `wire:collapse` alih-alih `show-collapse-button`, aksi "Keluar" dan tombol
  "Open" memicu aksi, serta kontrol Size List View nonaktif untuk simple +
  mobile.
- Contoh Portal Dashboard kini memakai komponen `sidebar` yang sama pada
  desktop dan viewport sempit. Pada viewport sempit, `drawer` hanya menjadi
  shell off-canvas; data menu, profil, logo, status aktif, dan aksinya tetap
  dirender oleh `sidebar`.
- `footer` memakai token komponen `--color-footer-*` (`footer-surface`,
  `footer-content`, `footer-content-hover`, `footer-social`, `footer-divider`)
  sebagai ganti warna mentah, sama dengan kit React. Tampilannya tidak berubah;
  warna footer kini bisa ditimpa lewat token di CSS aplikasi.
- Tampilan mobile `table` (lebar tabel di bawah 576px), sama dengan kit
  React:
  - Toolbar: kotak pencarian satu baris penuh, lalu tombol dua per baris
    dengan lebar sama. Tombol ganjil terakhir melebar penuh. Mulai 576px
    kembali satu baris. Pembungkus slot `actions` kini `contents` di tabel
    sempit, jadi tombolnya langsung ikut tata letak toolbar.
  - Footer: pemilih jumlah baris dan Pagination rata tengah, sebelumnya rata
    kiri.
- Toolbar `table` mulai 576px: kotak cari kini mengisi sisa ruang sampai 22rem
  dan boleh menyempit sampai 10rem (sebelumnya selalu minimal 22rem), supaya
  pencarian, Filter Data, dan tombol aksi tetap sebaris di tabel selebar
  ±800px, sama dengan kit React.
- **Footer `table` disusun ulang** (memutus tampilan lama), sama dengan kit
  React:
  - Pemilih jumlah baris di kiri, Pagination di kanan.
  - Labelnya kini "Menampilkan [n] Data", sebelumnya "Baris per halaman".
  - Tombol pemilih jumlah baris kini berlatar abu-abu tanpa garis.
  - Ringkasan "Menampilkan 1–10 dari 50 data" tidak tampil lagi, jadi
    `pagination.summary` belum berpengaruh.
- Warna gelap `pagination` (`dark-mode`), sama dengan kit React: kotak nomor
  gray-700 dengan garis gray-600, sebelumnya gray-800 dengan garis gray-700.
  Halaman aktif tema `primary` kini primary-900, `purple` kini purple-900,
  `default` kini gray-600.
- `table`: tombol aksi baris theme `gray` tone `dark` outline kini bergaris
  gray-500, sebelumnya gray-700, sama dengan kit React.
- `table` ber-`dark-mode`: tombol aksi baris `variant` outline kini putih
  (garis dan teks gray-50, hover berlatar putih dengan teks gray-700),
  mengikuti Button `dark-mode`. Sebelumnya memakai warna theme-nya, mis.
  primary-700 yang nyaris tak terbaca di baris gray-700. Tombol filled tidak
  berubah. Sama dengan kit React.
- Kolom otomatis `table` (tanpa `columns`) kini rata kiri, judul maupun isi
  selnya. Sebelumnya isi sel di tengah sementara judulnya di kiri. Sama dengan
  kit React.
- Kotak cari toolbar `table` kini komponen `search` (platform `compact`,
  tanpa tombol), bukan kotak buatan sendiri. Rupanya mengikuti Search: tinggi
  37px (sebelumnya 40px), latar token `search-field-surface`, garis fokus
  primary-500 tanpa ring, dan disabled berlatar `field-disabled` (sebelumnya
  diredupkan `opacity-60`). Atribut di `search` tetap diteruskan ke `<input>`,
  `class` ke pembungkusnya. Sama dengan kit React.
- Checkbox di panel Filter Data `table` kini platform `default` (kotak 16px,
  label 14px) di tabel lebar, dan ukuran `mobile` (kotak 14px, label 12px) di
  rupa mobile (`data-table-mobile`, tabel di bawah 640px). Sebelumnya selalu
  `mobile`. Sama dengan kit React.
- Bawaan `dark-mode` pada `badge` kini `null` (ikut Table bila di dalam sel
  Table, selain itu terang). Nilai yang diisi langsung berperilaku sama.
- `sidebar`: item dropdown profil menerima `attributes` (padanan `onClick`,
  mis. `['wire:click' => 'logout']`), `target`, dan `rel`, setara kit React.
  `x-on:click` milik pemakai dijalankan sebelum menu ditutup, dan item
  nonaktif tidak meneruskan aksinya.
- `drawer`: item dan sub-item menerima `target` dan `rel`; item menerima
  `collapsible` (chevron tanpa anak). Sub-item tanpa `active` menjadi aktif
  saat diklik. Prop `close-label` dan `show-close-button` mengatur tombol
  tutup header. Semuanya setara kit React.
- `drawer`: status submenu mengikuti kit React. `default-expanded` (kunci
  `defaultExpanded` pada `items`) mengatur status awal; `expanded` juga
  menyinkronkan state bila server merender nilai lain. Event
  `expanded-change` (`detail.expanded`, `detail.label`) dikirim setiap
  submenu dibuka/ditutup, padanan `onExpandedChange`.
- `drawer`: slot `after-items`, padanan `afterItems`, untuk konten setelah
  seluruh `items` di body yang sama.
- `list-view`: item dan article menerima `target` dan `rel`; `target="_blank"`
  tanpa `rel` otomatis memakai `rel="noreferrer noopener"`, setara kit React.
- `list-view`: `pin-attributes` (kunci `pinAttributes` pada `items`),
  padanan `onPin`, menjadikan lencana pin article tombol (`role="button"`,
  `tabindex`, hover) yang kliknya tidak diteruskan ke kartu.
- `list-view`: kunci `content` pada `items` (dan slot pada mode satu item),
  padanan `children`, menambah isi di kolom teks: di bawah badge (simple)
  atau di bawah judul (article). Kunci `as` pada `items` mengatur tag
  kartu, mis. `li` di dalam `as="ul"`, padanan prop `as` ListViewItem.
  Subkomponen `ListView.Item`/`ListView.Article` sengaja tidak dibuat,
  supaya List View tetap satu komponen; susun item lewat `items`.
- `text-area` type `editor`: bingkai dan garis pemisah toolbar kini gray-600
  di tema gelap (sebelumnya gray-300), sesuai desain. Warnanya dari token
  baru `--color-text-area-frame`, yang tetap gray-300 di tema terang.
- `button` kini memakai kursor pointer.

### Diperbaiki

- `navbar`: Drawer navigasi Back Office kembali merender `items` ketika tidak
  memakai `table-of-contents`, dan ikon trigger Drawer mengikuti arah ikon kit
  React.
- `modal`: Button action kini mengikuti tema gelap dari pembungkus saat
  `dark-mode`/`data-theme` tidak diberikan, dan ikon Popup berbentuk `Htmlable`
  dapat menentukan ukuran serta warnanya sendiri seperti `ReactElement` di kit React.
- `modal`: trigger kini tetap berupa native `<button>` seperti kit React;
  `href`/anchor ditolak, tipe bawaan tetap `button`, dan pembukaan dibatalkan
  ketika handler consumer memanggil `preventDefault()`, tombol `disabled`, atau
  `aria-disabled="true"`.
- `modal`: handler klik milik consumer kini dijalankan sebelum handler internal
  pada trigger dan dialog serta dapat membatalkannya dengan `preventDefault()`.
  Listener `open-change` dipasang pada root pengirim event, `dark-mode="false"`
  membentuk boundary terang, dan tema Modal tidak lagi mengubah trigger milik
  consumer.
- `navbar`: pengukuran kapasitas menu desktop kini dilakukan langsung saat
  inisialisasi, sehingga navigasi tidak tertahan tersembunyi satu frame ekstra
  sebelum tampil.
- `navbar`: menghapus auto-margin tambahan pada kelompok identity desktop agar
  jarak menu ke tombol notifikasi mengikuti layout kit React.
- `table`: pemilih jumlah baris tidak lagi mencetak atribut HTML `attached`
  yang tersisa dari prop lama Dropdown (sudah dihapus).
- `search`: garis tipis `ring-gray-500` mode gelap pada Search berkategori
  kini terlihat utuh. Ring dilukis di lapisan `::after` di atas kategori dan
  field (tanpa tombol cari) dan disembunyikan saat fokus. Search polos juga
  mendapat ring yang sama di mode gelap.
- Docs `drawer`: warna teks, ikon, state aktif, submenu, dan hover pada preview
  statis sekarang mengikuti palet dark mode komponen di Playground; hover
  tidak lagi memakai surface biru terang.
- `popover`: listener `wire:open-change`, `x-on:open-change`, dan
  `@open-change` kini dipasang pada elemen root tempat event `open-change`
  dikirim, sehingga binding Livewire menerima perubahan state.
- Tooltip `clipboard` varian segmented kini ditutup saat Escape ditekan tanpa
  memindahkan fokus, setara perilaku kit React.
- `spinner` kini menyaring atribut `width`, `height`, `viewBox`, dan `fill`
  agar ukuran serta geometri SVG tidak dapat ditimpa consumer, setara kontrak
  props kit React.
- `popover` kini memakai token surface, border, dan content yang sama dengan
  React sehingga mengikuti boundary ambient `data-theme`. Cleanup listener,
  observer, dan frame fokus dilengkapi; perubahan `side` saat panel terbuka
  memicu pengukuran ulang; trigger anchor ditolak. Handler trigger consumer
  kini dirangkai sebelum toggle internal dan dapat membatalkannya dengan
  `preventDefault()`. Listener `open-change` kini dipasang di pembungkus agar
  menerima event Alpine, dan `data-theme` consumer dapat meng-override
  `dark-mode`. Listener native `beforetoggle` consumer kini disaring agar
  lifecycle tetap dikelola Popover. Docs, Playground, kontrak trigger dan
  tema, aksesibilitas, serta Properties juga diselaraskan dengan React.
- `clipboard` mempertahankan write-lock sampai operasi Clipboard API selesai,
  mengabaikan hasil lama setelah nilai berubah atau menjadi disabled, serta
  melepas fokus dan seleksi input ketika dinonaktifkan. Hasil operasi yang
  selesai setelah komponen dihancurkan juga diabaikan, dan error listener
  event tidak lagi dapat mengubah feedback copy. Prefix pada variant default
  kini dilaporkan sebagai kombinasi prop yang tidak valid.
- `avatar`: URL foto yang pernah gagal kini dicoba kembali ketika `src`
  berubah lalu kembali ke URL tersebut. Docs dan Playground juga diselaraskan
  dengan React: snippet initials memakai `UI`, nama kosong tetap menghasilkan
  props valid, serta preview dan kode Penggunaan mempunyai semantik aksesibel
  yang sama. Fallback `initials` tanpa `name`, `initials`, atau slot kini
  dilaporkan sebagai prop tidak valid; production menampilkan `?` alih-alih
  lingkaran kosong.
- `sidebar`: area profil tanpa `href` tidak lagi melompat ke `#` saat
  diklik.
- `drawer`: dialog yang ditutup dengan cara lain (mis. `form
  method="dialog"`) kini ikut menyetel state `open` dan mengirim event
  `close`, seperti `handleNativeClose` di kit React. Chevron submenu yang
  terbuka sudah terputar sejak render server.
- `sidebar`: menu dan submenu tanpa `href` (atau `href="#"`) tidak lagi
  melompat ke `#` saat diklik. Chevron submenu yang terbuka karena item atau
  anaknya aktif kini sudah terputar sejak render server, dan tombol submenu
  saat ringkas berlabel "Buka sidebar untuk melihat submenu …", setara kit
  React.
- `sidebar`: tombol collapse yang nonaktif kini berkursor `not-allowed`,
  sama dengan kit React.
- `list-view`: tombol aksi tidak lagi mencetak kode mentah seperti
  `@if="@if"` dan `actionDisabled="actionDisabled"` sebagai atribut.
  `action-click` dan `action-attributes` kini benar-benar sampai ke tombol
  aksinya.
- `font-medium` dan `font-semibold` kini tampil 500 dan 600 di Lato. Lato
  2.0 ikut paket (`resources/fonts`, lisensi OFL), salinan persis dari kit
  React, dengan kesembilan ketebalan; Lato dari Google Fonts hanya punya
  100, 300, 400, 700, dan 900, jadi sebelumnya keduanya tampil 400 dan 700.
  `styles.css` tidak lagi memuat Lato dari Google Fonts; Vite menyalin berkas
  `.woff2`-nya ke `public/build`.
- `button` dengan `href` kosong kini dirender sebagai `<button>`, bukan `<a>`
  tanpa tujuan.

## [0.1.1] - 2026-10-26

### Diubah

- README paket: petunjuk install dari Packagist, constraint `^0.1` selama
  versi masih `0.x`, dan cara memakai salinan lokal lewat path repository.

## [0.1.0] - 2026-10-26

Rilis pertama.

### Ditambahkan

- Komponen Blade setara kit React: `alert`, `avatar`, `badge`, `breadcrumb`,
  `button`, `card`, `container`, `dropdown`, `footer`, `hero`, `icon`,
  `pagination`, `spinner`, dan `toast`. Markup, class, dan atribut ARIA-nya
  diuji sama dengan `@ceplok-ui/design-kit-react` di browser.
- Elemen form setara kit React: `checkbox`, `datepicker`, `floating-label`,
  `input-field`, `radio`, `search`, `select`, `text-area`, `toggle`, dan
  `upload`. Kontrol aslinya (`<input>`, `<textarea>`, `<select>`) tetap ada,
  jadi `name`, `required`, pengiriman formulir, keyboard, dan pembaca layar
  bekerja apa adanya.
- Dropdown sebagai menu aksi atau daftar pilihan (`listbox`) dengan Popover
  API: penelusuran panah, Home/End, dan ketikan; bentuk `attached` yang
  menempel pada tombolnya. Daftar pilihan Select dan kategori Search memakai
  panel yang sama.
- Table (`table`, belum stabil: prop dan markup-nya masih bisa berubah di
  rilis minor) setara kit React: toolbar pencarian, filter kolom, dan slot
  aksi; kolom bertingkat, kolom menempel, baris zebra, size `compact`,
  pengurutan per kolom (`sort-value`, `sort-fn`, `sort-directions`,
  `sort-resettable`, `sort-icon`), seleksi baris dengan "pilih semua", tombol
  aksi baris, kolom gambar dan berkas dengan pratinjau, serta pagination
  dengan pilihan jumlah baris. Komponen pendukungnya `table-image` dan
  `table-file`.
  - Urutan dan halaman dikelola server: judul kolom dan tombol halaman
    mengirim event `sort-change`, `page-change`, dan `page-size-change`.
    Tanpa `manual` Table mengurutkan dan memotong `data` sendiri; paginator
    Laravel (`LengthAwarePaginator`) otomatis dianggap `manual`.
  - Baris yang dicentang diikat `wire:model` (event `selection-change`);
    kolom yang disembunyikan diurus Alpine (event `hidden-columns-change`).
- Popover (`popover`) setara kit React: panel informasi non-modal dengan
  panah, Popover API untuk top layer, Escape, dan light dismiss; posisi
  `side` yang berbalik dan dijepit di dalam layar; `dark-mode`; `wire:model`
  dan event `open-change`.
- Modal (`modal`) setara kit React: `<dialog>` bawaan dengan variant
  `default` dan `popup`, size `s` dan `m`, slot `trigger` dan `footer`,
  `close-on-backdrop`, `close-on-escape`, `show-close-button`, `wire:model`
  dan event `open-change`. `<dialog>`-nya `wire:ignore.self` supaya tidak
  ditutup morph Livewire saat komponen di sekitarnya dirender ulang.
- Token CSS (`resources/css/tokens.css`) dan entry stylesheet
  (`resources/css/styles.css`), disalin dari kit React.
- 411 ikon outline dan 340 ikon solid Flowbite (`ceplok-o-*`, `ceplok-s-*`)
  dari `flowbite-react-icons` 1.3.1, plus 30 logo brand (`brand-*`) yang
  bawaannya `aria-hidden="true"`.
- Plugin Alpine (`resources/js/index.js`): `ceplokDismissible`,
  `ceplokAvatar`, `ceplokPagination`, `ceplokDropdown`, `ceplokSelect`,
  `ceplokSearch`, `ceplokDatepicker`, `ceplokUpload`, `ceplokFloatingLabel`,
  `ceplokInputField`, `ceplokTextArea`, `ceplokTable`, `ceplokTablePreview`,
  `ceplokPopover`, dan `ceplokModal`.
- Enum untuk setiap prop berpilihan (`CeplokUi\DesignKit\Enums`) dan
  pemeriksa prop saat render: error yang jelas saat `app.debug` aktif, nilai
  bawaan plus laporan ke log di production.
- Integrasi Livewire:
  - `wire:model` dan event `dismiss` pada Badge, Alert, dan Toast, dengan nilai
    awal yang dibaca dari properti Livewire.
  - `wire:model` dan event `page-change` pada Pagination, serta mode tautan
    lewat prop `url`.
  - Atribut tambahan per item Breadcrumb, per item Dropdown, dan per tombol
    Hero, mis. `wire:navigate` atau `wire:click`.
  - `wire:model` pada seluruh elemen form, dengan nilai awal yang dirender
    server: isian teks (kecuali kata sandi), pilihan Select dan kategori
    Search, tanggal Datepicker, serta centang Checkbox, Radio, dan Toggle
    menurut aturan Livewire. Upload mendukung unggahan Livewire, termasuk
    berkas yang dijatuhkan ke area attach.
  - Event padanan callback React: `clear`, `submit`, `toolbar-action`,
    `search`, `category-change`, `change` (Datepicker), dan `files-change`,
    untuk ditangkap `wire:*` atau `x-on:*`.
  - Keadaan Alpine bertahan saat Livewire merender ulang: ekspresi `x-data`
    tidak memuat nilai yang ikut berganti, opsi Select berkunci `wire:key`,
    dan panel yang sedang terbuka ditempatkan lagi setelah atribut `style`-nya
    diganti morph.
- ID kontrol form yang stabil antar-render (`FieldId`), diturunkan dari
  `wire:model`, `x-model`, atau `name`, dan tetap unik bila satu field muncul
  lebih dari sekali.
- Kompilasi Blaze untuk semua komponen, dan
  `php artisan vendor:publish --tag=ceplok-views` untuk menyesuaikannya.

### Migrasi dari `tpl/design-kit`

Paket ini menggantikan `tpl/design-kit` (dan paket npm `@tpl/design-kit`).

- Ganti `composer require tpl/design-kit` dengan
  `ceplok-ui/design-kit-livewire`, dan awalan komponen `<x-dk::…>` dengan
  `<x-ceplok::…>`.
- Props mengikuti kit React. Contohnya, Button memakai `variant` `filled`/
  `outline` ditambah `theme` dan `tone`; varian lama `primary`, `secondary`,
  `danger`, dan `ghost` tidak ada lagi.
- Ikon `themesberg/flowbite-blade-icons` (`flowbite-o-*`, `flowbite-s-*`) diganti set
  Flowbite milik kit (`ceplok-o-*`, `ceplok-s-*`), yang path SVG-nya sama
  dengan kit React.
- Paket npm tidak dibutuhkan lagi: perilaku Alpine ikut paket Composer dan
  didaftarkan dengan `Alpine.plugin(ceplok)`.
