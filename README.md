# ceplok-ui/design-kit-livewire

Design token, tipografi, dan komponen **Blade + Alpine.js (Tailwind v4)** untuk
Ceplok Design System, untuk aplikasi Laravel dan Livewire. Padanan
`@ceplok-ui/design-kit-react`: markup, class, token, dan ikonnya sama persis
dengan kit React. Kesetaraannya
diuji dengan membandingkan DOM, atribut, dan computed style kedua kit di
browser.

Semua komponen adalah komponen Blade anonim yang dikompilasi
[Blaze](https://github.com/livewire/blaze), jadi tetap ringan walau dirender
berulang kali di dalam komponen Livewire.

Mengubah kode kit? Baca [HOWTO.md](HOWTO.md) untuk cara mencatat perubahan di
[CHANGELOG.md](CHANGELOG.md) dan merilis versi baru.

## Isi

- **Token** (`@theme`): palet warna, alias semantik (`brand`, `feedback-*`,
  `content`, `surface`, `border`), token komponen (`alert-*`, `toast-*`,
  `breadcrumb-*`, …), skala tipografi (`display` → `caption`), spacing,
  radius, shadow, ketebalan huruf (`font-thin` → `font-black`), font Lato
  serta font alternatif Inter (`font-alt`) dan Arial (`font-alt-2`). Disalin
  apa adanya dari kit React.
- **Font**: Lato 2.0 (sembilan ketebalan plus italic, lisensi OFL) yang ikut
  paket, salinan persis dari kit React.
- **Komponen**: `alert`, `avatar`, `badge`, `breadcrumb`, `button`, `card`,
  `clipboard`, `container`, `drawer`, `dropdown`, `footer`, `hero`, `icon`, `modal`,
  `list-view`, `pagination`, `popover`, `sidebar`, `spinner`, `table`
  (beserta `table-image` dan `table-file`; belum stabil, prop dan markup-nya
  masih bisa berubah), `table-of-contents`, `timeline`, `toast`.
- **Elemen form**: `checkbox`, `datepicker`, `floating-label`, `input-field`,
  `radio`, `search`, `select`, `text-area`, `toggle`, `upload`.
- **Ikon**: 411 ikon outline dan 340 ikon solid Flowbite (salinan persis
  `flowbite-react-icons` yang dipakai kit React), plus 30 logo brand.
- **Plugin Alpine** untuk perilaku interaktif: buka/tutup Alert, Badge, dan
  Toast, foto Avatar yang gagal dimuat, Pagination, panel Dropdown beserta
  daftar pilihan Select dan kategori Search, kalender Datepicker, Upload,
  label Floating Label, kata sandi dan tombol hapus Input Field, seleksi
  baris dan filter kolom Table, posisi Popover, buka/tutup Modal, scroll-spy
  Table of Contents, toolbar Text Area, peringkasan level Breadcrumb,
  buka/tutup Drawer beserta submenu-nya, serta collapse dan menu profil
  Sidebar.

## Persyaratan

- PHP 8.2+, Laravel 11, 12, atau 13.
- Tailwind CSS v4 di aplikasi consumer (paket mengirim CSS sumber, bukan CSS
  yang sudah dikompilasi).
- Alpine.js untuk komponen interaktif. Livewire 4 sudah membawanya.

## Install

```bash
composer require ceplok-ui/design-kit-livewire
```

Paketnya tersedia di [Packagist](https://packagist.org/packages/ceplok-ui/design-kit-livewire).
Service provider terdaftar otomatis (package discovery), jadi komponen
`<x-ceplok::…>` langsung bisa dipakai setelah CSS dan JavaScript di bawah
dipasang.

Selama versinya masih `0.x`, rilis minor (mis. `0.1` ke `0.2`) boleh memutus
kompatibilitas; `^0.1` hanya mengambil `0.1.x`. Perubahan yang memutus
kompatibilitas ditandai di [CHANGELOG.md](CHANGELOG.md).

Untuk mengembangkan kit dari salinan lokal, arahkan Composer ke foldernya
lewat path repository di `composer.json` aplikasi:

```json
"repositories": [
    { "type": "path", "url": "../design-kit-livewire" }
]
```

lalu `composer require ceplok-ui/design-kit-livewire:@dev`. Composer membuat
symlink, jadi perubahan di folder kit langsung terbaca aplikasi.

### CSS

Di `resources/css/app.css`:

```css
@import '../../vendor/ceplok-ui/design-kit-livewire/resources/css/styles.css';
@source '../../vendor/ceplok-ui/design-kit-livewire/resources/views/**/*.blade.php';
```

Jangan menambahkan `@import 'tailwindcss'` lagi: `styles.css` sudah
memanggilnya, berikut token, font, base layer, class `.ds-*`, dan animasi
masuk komponen. Baris `@source` wajib ada karena Tailwind v4 tidak memindai
`vendor/`. Tanpa baris itu komponen tetap dirender, tetapi tanpa satu pun
class utility-nya, dan tidak ada error yang muncul.

Bila aplikasi sudah punya base style sendiri dan hanya butuh token:

```css
@import 'tailwindcss';
@import '../../vendor/ceplok-ui/design-kit-livewire/resources/css/tokens.css';
@source '../../vendor/ceplok-ui/design-kit-livewire/resources/views/**/*.blade.php';
```

Dengan cara ini font, base layer, class `.ds-*`, dan animasi masuk Alert,
Badge, serta Toast ikut hilang.

Font Lato 2.0 ikut paket (`resources/fonts`, lisensi OFL) dengan kesembilan
ketebalan, jadi setiap token `--font-weight-*` tampil apa adanya. Vite menyalin
berkas `.woff2`-nya ke `public/build`, dan browser hanya mengunduh ketebalan
yang dipakai halaman (sekitar 180 KB per ketebalan). Inter dimuat dari Google
Fonts oleh browser, jadi build tidak butuh koneksi internet.

### JavaScript

Dengan Livewire 4, bundel Livewire dan Alpine-nya di `resources/js/app.js`,
lalu daftarkan plugin kit sebelum Livewire berjalan:

```js
import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import ceplok from '../../vendor/ceplok-ui/design-kit-livewire/resources/js/index.js';

Alpine.plugin(ceplok);
Livewire.start();
```

Layout-nya memakai `@livewireStyles` dan `@livewireScriptConfig`, bukan
`@livewireScripts`. Jangan memuat Alpine terpisah: Alpine yang dimuat dua kali
gagal diinisialisasi.

Tanpa Livewire:

```js
import Alpine from 'alpinejs';
import ceplok from '../../vendor/ceplok-ui/design-kit-livewire/resources/js/index.js';

Alpine.plugin(ceplok);
Alpine.start();
```

## Pakai

```blade
<x-ceplok::card title="Halo" description="Kartu dari design kit">
    <x-slot:actions>
        <x-ceplok::button :left-icon="svg('ceplok-o-check')">Simpan</x-ceplok::button>
    </x-slot:actions>
</x-ceplok::card>
```

Prop ditulis kebab-case (`dark-mode`, `icon-only`, `current-page`). Nilai
pilihan bisa string atau kasus enum di `CeplokUi\DesignKit\Enums`, mis.
`:variant="ButtonVariant::Outline"`, berguna sebagai properti Livewire yang
bertipe.

### Prop diperiksa saat render

Blade tidak punya tipe untuk prop komponen anonim, jadi kit memeriksanya
sendiri. Nilai yang tidak dikenal, mis. `<x-ceplok::badge variant="hijau">`,
langsung menjadi error yang menyebut komponen, prop, dan pilihan yang sah
selama `app.debug` aktif (lokal dan tes). Di production halaman tidak ikut
gagal: komponen memakai nilai bawaannya dan kesalahannya dilaporkan ke log.

Atribut statis selalu tiba sebagai string, jadi `dismissible="false"` di Blade
biasa berarti **true**. Kit menerima `"true"`/`"false"` (juga `"1"`/`"0"`) apa
adanya dan menolak nilai lain, tetapi bentuk yang dianjurkan tetap
`:dismissible="false"`.

## Komponen & props

| Komponen | Props utama |
| --- | --- |
| `button` | `variant`: `filled \| outline`, `theme`: `primary \| green \| gray \| purple \| orange \| yellow`, `dark-mode`, `size`: `xs \| s \| base \| l \| xl`, `type`, `icon-only`, `as`: `button \| anchor`, `wire-click`, slot/prop `left-icon`, `right-icon`. `tone`: `light \| dark` deprecated; gunakan `dark-mode` |
| `badge` | `variant`: `gray \| brand \| danger \| warning \| success`, `size`: `sm \| lg`, `icon`, `dismissible`, `open`, `dark-mode` |
| `avatar` | `src`, `name`, `alt`, `initials` (atau slot), `fallback`: `initials \| female \| male`, `size`: `small \| default \| large`, `dark-mode` (deprecated) |
| `spinner` | `size`: `default \| large`, `aria-label`, `aria-hidden` |
| `clipboard` | `value`, `variant`: `default \| segmented`, `platform`: `default \| mobile`, `prefix`, `label`, `helper-text`, `disabled`, `dark-mode` |
| `alert` | `variant`: `success \| danger \| warning \| info \| purple`, `heading`, `icon` (slot, atau `:icon="false"`), `dismissible`, `open`, slot `actions`, `dark-mode` |
| `toast` | `variant`, `heading`, `icon`, `dismissible`, `open`, slot `actions`, `dark-mode` |
| `card` | `image`, `image-alt`, `title`, `description` (prop atau slot), `href`, `link-label`, slot `actions`, `dark-mode` |
| `container` | `size`: `prose \| default \| wide \| full`, `as` (bawaan `div`), `padded`, `dark-mode` |
| `icon` | slot berisi `<svg>` yang memakai `currentColor` |
| `breadcrumb` | `items` (`label`, `href`, `icon`, `attributes`), slot `separator`, `size`: `sm \| base`, `background`: `bg \| none`, `dark-mode`. Label dibatasi 12 karakter di mobile dan 17 di desktop; bila level tidak muat, level tengah diringkas menjadi "…" |
| `pagination` | `current-page`, `total-pages`, `theme`: `default \| primary \| purple`, `size`: `base \| s \| responsive`, `url`, `dark-mode` |
| `drawer` | `open`, `position`: `right \| left \| top \| bottom`, `size`: `s \| m \| l \| xl \| full`, `close-on-overlay-click`, `close-on-esc`, `eyebrow`, `header`, `close-label`, `show-close-button`, `items`, slot `after-items`, `theme`, `footer`, `font`, `preview`, `dark-mode`. Tiap item: `label`, `icon`, `badge`, `href`, `target`, `rel`, `active`, `disabled`, `defaultExpanded`, `expanded`, `collapsible`, `theme`, `attributes`, `children` (sub-item: `label`, `href`, `target`, `rel`, `active`, `disabled`, `attributes`). Parent dengan `children` selalu menjadi disclosure button dan otomatis aktif bila salah satu anak aktif; sub-item tanpa `active` menjadi aktif saat diklik. Mengklik item tidak menutup Drawer. Gunakan slot bebas untuk konten seperti Sidebar responsif |
| `sidebar` | `items`, `groups`, `logo`, `collapsed-logo`, `user` (`name`, `profileLabel`, `avatar`, `initials`, `href`, `attributes`, `items`/`groups` dropdown: `label`, `description`, `icon`, `href`, `target`, `rel`, `external`, `tone`, `disabled`, `attributes`), `sticky`, `collapsed`, `show-collapse-button`, `footer`, `dark-mode`. Avatar profil memakai komponen `avatar`; lebar lewat kelas `w-[280px]`/`w-[72px]` |
| `navbar` | `navbar-type`: `front-office \| back-office`, `brand`, `items`, `sidebar-items`, `sidebar-user`, `table-of-contents`, `search`, `account`, `guest-actions`, `notification-trigger`, `dark-mode`, `mobile-navigation-open`; destination dan disclosure mengikuti discriminated data contract React. `table-of-contents` khusus BO menambahkan TOC collapsible di bagian terbawah Drawer mobile. |
| `list-view` | `items` atau satu item langsung lewat props; `gap`: `none \| sm \| md \| lg`, `size`, `platform`: `desktop \| mobile`, `decoration`, `dark-mode`, `interactive-feedback`, `as`, `variant`: `simple \| article`, `title`, `description`, `metadata`, `icon`, `badge`, `action-label`, `action-href`, `action-disabled`, `action-button-size`, `action-wire-click`, `action-click`, `action-attributes`, `href`, `target`, `rel`; article: `subject`, `category`, `timestamp`, `views`, `comments`, `likes`, `pinned`, `pin-attributes`. Di `items` juga `content` (isi tambahan), `as` (tag kartu), dan `attributes`; di mode satu item, slot menjadi isi tambahan. Tidak ada subkomponen `list-view.item` |
| `popover` | slot `trigger` (atribut slot menjadi props Button kit, atau `<button>` polos dengan `raw`), `title` (prop atau slot), slot isi, `side`: `top \| right \| bottom \| left`, `dark-mode`, `open` |
| `modal` | slot `trigger` (Button kit dalam button mode, atau native `<button>` dengan `raw`; anchor tidak didukung; opsional bila diikat `wire:model`/`x-model`), `variant`: `default \| popup`, `size`: `s \| m`, `title` (prop atau slot), `icon` (nama ikon, `Htmlable`, atau `false`; `Htmlable` mengatur presentasinya sendiri), slot `footer`, `close-on-backdrop`, `close-on-escape`, `show-close-button`, `close-label`, `open`, `dark-mode` |
| `table` | Belum stabil. `columns` (array kolom: `key`, `header`, `cell`, `actions`, `image`, `file`, `children`, `sortable`, `sort-value`, `sort-fn`, `sort-directions`, `sort-resettable`, `sort-icon`, `align`, `header-align`, `emphasis`, `width`, `min-width`, `max-width` (isi turun paling banyak 2 baris lalu dipotong "…", teks lengkap di `title`; tidak untuk `actions`, `image`, `file`), `hideable`, `wrap`), `data` (array, Collection, atau `LengthAwarePaginator`), `row-key`, `size`: `normal \| compact`, `sticky`, `search`, `filter`, slot `actions`, `selectable`, `selected-keys`, `sort`, `sort-icon`, `header-align`, `pagination`, `manual`, `striped`, `dark-mode`, `loading`, `empty-text`. Di bawah lebar 640px tabel otomatis `compact`, dan toolbar serta footer-nya menata ulang diri. Berbeda dari React: yang mengatur ini container query CSS (`@max-[638px]:`, yaitu lebar isi tabel tanpa garis 1px kiri-kanan), bukan ResizeObserver yang merender ulang, supaya HTML pertama dari server sudah benar dan morph Livewire tidak menimpa rupanya. Mulai 576px kotak cari toolbar mengisi sisa ruang (10rem–22rem) supaya tombol aksi tetap sebaris. Kotak cari itu komponen `search` (platform `compact`, tanpa tombol). Checkbox Filter Data berukuran `default` di tabel lebar dan `mobile` di rupa mobile |
| `table-image`, `table-file` | Gambar atau berkas di sel Table, dengan pratinjau. `table-image`: `src`, `alt`, `caption`, `show-caption`, `preview`, `thumb-class`, `caption-class` (khusus Livewire: membungkus caption di bawah gambar kecil dengan `<span>` berkelas itu; dipakai Table untuk menyembunyikannya di mobile). `table-file`: `name`, `href`, `type`: `image \| pdf \| file`, `preview` |
| `table-of-contents` | `items` (`id`, `label`, `href`), `title` (`:title="false"` menyembunyikannya, padanan `title={null}`), `active-id`, `scroll-spy`, `offset`, `get-href` (pola dengan `{id}` atau closure), `anchor`, `max-height`, `scroll-container` (selector CSS, padanan `scrollContainer`), `dark-mode`, `layout` (`auto`, `list`, `drawer`, `collapsible`), `drawer-contained`. Drawer-nya `<x-ceplok::drawer>`; `collapsible` menampilkan daftar inline yang dapat dibuka. Berbeda dari React: daftar di Drawer selalu dirender supaya markup Livewire sama di setiap render |
| `timeline` | `items` (`name`, `role`, `time` (string ISO 8601 dengan jam atau `DateTimeInterface`, ditulis `01 Jan 2026 · 09:05`), `elapsed`, `description`, `details`, `attachments` (`name`, `href`, `target`, `download`), `status` (kunci Badge + `label`, `class`, `attributes`), `avatar`, `initials`), `platform`: `desktop \| mobile`, `size`: `large \| small`, `labels` (`elapsed`, `details`, `attachments`, `months`), `dark-mode` |
| `hero` | `type`, `centered-content`, `platform`, `heading`, `sub-heading`, `description`, `show-heading`, `show-button`, `button-label`, `button-href`, `button-attributes`, `image`, `image-alt`, `image-orientation`, slot `image-content`, `dark-mode` |
| `footer` | `logo`/`logo-alt` atau slot `logo-content`, `menus`, `copyright` (prop atau slot), `socials`, `fluid` |
| `dropdown` | slot `trigger` (atribut slot menjadi props Button kit, atau `<button>` polos dengan `raw`), `items` atau `groups` (`label`, `separator`, `items`), slot isi bebas, `align`: `start \| center \| end`, `close-on-select`, event `dropdown-close`, `content-label`, `content-class`, `panel-id`, `dark-mode`. Event dari luar dikirim ke `window` dengan `detail.panelId`; event dari dalam cukup bubble ke root Dropdown. Tiap item: `label`, `description`, `icon`, `href`, `target`, `rel`, `current`, `tone`: `default \| danger`, `disabled`, `selected`, `selected-when`, `attributes` |
| `input-field` | `label`, `helper-text`, `icon` (slot, atau `:icon="false"` untuk melepas gembok password), `type`, `platform`: `default \| mobile`, `state`: `default \| typing \| inactive \| failed`, `application`: `default \| purple`, `clearable`, `dark-mode` |
| `floating-label` | `label`, `helper-text`, `icon`, `platform`, `state`: `default \| active \| error`, `application`, `clearable`, `dark-mode` |
| `text-area` | `label`, `hint`, `helper-text`, `type`: `default \| editor`, `platform`, `application`, slot `toolbar`, `submit-label`, `dark-mode` |
| `select` | `label`, `info`, `helper-text`, `placeholder`, `options` (atau `<option>`/`<optgroup>` di slot), `value`, `state`: `default \| inactive`, `application`, `dark-mode` |
| `search` | `label`, `helper-text`, `button-label`, `trigger`: `enter \| change \| auto`, `debounce`, `platform`: `default \| mobile \| compact`, `show-button`, `application`, `categories`, `category`, `category-placeholder`, `category-attributes`, `dark-mode` |
| `datepicker` | `type`: `single \| period \| multiple`, `label`, `placeholder`, `end-placeholder`, `shortcuts`, `min`, `max`, `platform`, `value`, `name`, `disabled`, `dark-mode` |
| `upload` | `label`, `helper-text`, `type`: `default \| attach`, `platform`, `application`, `button-label`, `replace-label`, `remove-label`, `placeholder`, `attach-label`, `attach-hint`, `dark-mode` |
| `checkbox`, `radio`, `toggle` | `label`, `helper-text`, `platform`: `default \| mobile`, `state`: `default \| inactive`, `application`: `default \| purple`, `dark-mode` |

Setiap komponen meneruskan atribut lain (`class`, `id`, `wire:click`,
`aria-*`, …) ke elemen terluarnya. Class pemakai disambung ke class bawaan,
sama seperti `cn()` di kit React.

Elemen form berbeda: atribut lain (`name`, `value`, `wire:model`, `required`,
`placeholder`, …) diteruskan ke kontrol aslinya — `<input>`, `<textarea>`,
atau `<select>` tersembunyi pada Select — sedangkan `class` dan `wire:key` ke
pembungkus terluar. Datepicker dan Dropdown meneruskan semuanya ke pembungkus
terluar. `id` kontrol dibuat stabil bila tidak diisi, jadi `<label for>` dan
`aria-describedby` tetap tertaut tanpa perlu menulis id sendiri.

### Spinner

`Spinner` adalah indikator loading SVG dengan dua ukuran: default 50×50px dan
`size="large"` 100×100px. Lingkaran latar memakai gray-200 dan arc proses
memakai primary-600. Spinner meneruskan atribut SVG native yang relevan, tetapi
geometri internalnya tetap dikendalikan komponen. Animasi berhenti saat pengguna
mengaktifkan reduced motion.

```blade
<x-ceplok::spinner aria-label="Memuat daftar pengguna" />

<div class="flex items-center gap-3">
    <x-ceplok::spinner size="large" aria-hidden="true" />
    <span>Memuat data…</span>
</div>
```

Tanpa `aria-hidden`, Spinner memiliki `role="status"` dan label default
`"Loading"`. Saat teks di sekitarnya sudah menjelaskan proses loading, gunakan
`aria-hidden="true"` agar status tidak diumumkan dua kali.

## Livewire

| Komponen | Integrasi |
| --- | --- |
| `badge`, `alert`, `toast` | `wire:model` mengikat tampil/sembunyi ke properti boolean, dan nilai awalnya dibaca dari properti itu, jadi HTML pertama dari server sudah benar. Tombol tutup memicu event `dismiss`: `wire:dismiss="hapusFilter('aktif')"`. |
| `pagination` | `wire:model.live="page"` mengikat halaman aktif. Setiap klik juga mengirim event `page-change` dengan `detail.page`. Untuk halaman Blade biasa, `url="/pengajuan?page={page}"` atau closure membuat setiap halaman menjadi tautan. |
| `clipboard` | Event `copy-success` membawa `detail.value`, sedangkan `copy-error` menandai kegagalan Clipboard API: `wire:copy-success="tersalin($event.detail.value)"`. |
| `drawer` | `wire:model` (atau `wire:model.live`) mengikat buka/tutup Drawer. Saat tombol tutup, backdrop, Esc, atau penutupan dialog lainnya menutup panel, event `close` dapat ditangkap: `wire:close="tutupDrawer"`. Aksi item lewat `attributes`, mis. `'attributes' => ['wire:click' => "buka('laporan')", 'x-on:click' => 'close()']`; seperti React, klik item tidak menutup Drawer sendiri. Event `expanded-change` (`detail.expanded`, `detail.label`) setiap submenu dibuka/ditutup. |
| `sidebar` | Tombol collapse mengirim event `collapse` dengan `detail.collapsed`; tangkap dengan `wire:collapse="$set('collapsed', $event.detail.collapsed)"`. Seperti `onCollapse` di React, pendengar itu sudah menampilkan tombolnya dalam keadaan aktif; `show-collapse-button` saja menampilkannya nonaktif. Klik menu dan area profil mengikuti `href` atau atribut `wire:*` di `attributes` item dan `user`, mis. `'attributes' => ['wire:click' => 'bukaProfil']`; menu dan profil tanpa `href` (atau `href="#"`) tidak melompat ke `#`. Item dropdown profil juga menerima `attributes`, mis. `['label' => 'Keluar', 'tone' => 'danger', 'attributes' => ['wire:click' => 'logout']]`. |
| `navbar` | `wire:model`/`x-model` mengikat navigasi mobile, padanan `mobileNavigationOpen` + `onMobileNavigationOpenChange`; event `open-change` membawa `detail.open`. Front Office memakai `account` atau `guest-actions`; Back Office memakai `sidebar-items`/`sidebar-user` untuk surface kiri dan `items` untuk Drawer kanan. |
| `list-view` | Tambahkan `action-wire-click` pada item langsung atau data `items` untuk menjadikan tombol aksi bawaannya target Livewire, mis. `action-wire-click="openBrief"`. Pada varian simple desktop maupun mobile, `action-disabled` menyembunyikan tombol dan memindahkan `action-href`, `action-wire-click`, `action-click`, serta `action-attributes` ke seluruh kartu. Tanpa `action-disabled`, kartu tidak otomatis menjadi target klik. `interactive-feedback="false"` mematikan feedback hover/active tanpa menghilangkan aksi kartu. Item simple dengan `attributes` berisi `wire:click` tanpa `href` dirender sebagai `<button>` (kecuali tombol aksinya tampil), dan `:pin-attributes="['wire:click' => 'sematkan']"` menjadikan pin article tombol. |
| `table-of-contents` | `wire:model` mengikat id entri yang disorot. Event `active-change` (`detail.id`) saat scroll-spy atau klik memindahkan sorotan, dan `item-click` (`detail.id`) sebelum tautan berjalan; `wire:item-click.prevent` membatalkan tautannya. Dengan `active-id` dari properti Livewire, nilai barunya diikuti setelah render ulang. |
| `timeline` | `'attributes' => ['wire:dismiss' => 'tutupStatus(2)']` pada `status` diteruskan ke Badge-nya; tombol tutup Badge yang `dismissible` memicu event `dismiss`. |
| `breadcrumb` | `'attributes' => ['wire:navigate' => true]` pada item diteruskan ke tautannya. |
| `hero` | `:button-attributes="['wire:click' => 'mulai']"` diteruskan ke tombolnya. |
| `input-field`, `floating-label`, `text-area` | `wire:model` diteruskan ke kontrolnya, dan nilai awalnya dirender server (kecuali kata sandi). Tombol hapus memicu event `clear`; Text Area editor memicu `submit` dan `toolbar-action` (`detail.action`): `wire:submit="kirim"`, `wire:toolbar-action="sisipkan($event.detail.action)"`. |
| `select` | `wire:model` dibawa `<select>` tersembunyi, dengan pilihan awal yang dirender server. Opsi boleh berganti dari server (mis. kabupaten yang mengikuti provinsi); labelnya ikut terbaca dari opsi terbaru. |
| `search` | Event `search` (`detail.value`, `detail.category`) saat Enter atau tombol cari ditekan, atau setiap isian berubah dengan `trigger="auto"`: `wire:search="cari($event.detail.value)"`. Kategori diikat lewat `:category-attributes="['wire:model.live' => 'kategori']"`. |
| `datepicker` | `wire:model` dipasang di tag komponennya: `'YYYY-MM-DD'` untuk single, `['start' => …, 'end' => …]` untuk period dan multiple. Event `change` (`detail.value`) di setiap pilihan; dengan `wire:model.live` rentang yang baru terisi tanggal mulainya tetap bisa diselesaikan. |
| `upload` | `wire:model` untuk unggahan Livewire (`WithFileUploads`), termasuk berkas yang dijatuhkan ke area attach. Tombol Remove ikut mengosongkan propertinya. Event `files-change` (`detail.files`). |
| `checkbox`, `radio`, `toggle` | `wire:model` dengan aturan Livewire: radio tercentang bila propertinya sama dengan `value`-nya, checkbox pada properti array bila `value`-nya ada di array itu, selebihnya mengikuti nilai boolean. Keadaan awalnya dirender server. |
| `dropdown` | `'attributes' => ['wire:click' => 'hapus(3)']` per item; panel menutup sendiri setelah baris ditekan. Pada daftar pilihan, `selected` dibaca saat render dan `selected-when` (ekspresi Alpine) mengikutinya di browser. |
| `table` | Urutan dan halaman milik server: judul kolom mengirim `sort-change` (`detail.sort`), tombol halaman `page-change` (`detail.page`), pilihan jumlah baris `page-size-change` (`detail.pageSize`): `wire:sort-change="$set('sort', $event.detail.sort)"`. Tanpa `manual` Table mengurutkan dan memotong `data` sendiri; `LengthAwarePaginator` otomatis `manual`. `wire:model` mengikat kunci baris yang dicentang (event `selection-change`). Kolom yang disembunyikan lewat Filter Data diurus Alpine (event `hidden-columns-change`). Kolom berisi closure, jadi buat di `render()` atau method, bukan properti publik. |
| `popover` | `wire:model` mengikat buka/tutup ke properti boolean; event `open-change` (`detail.open`). Posisi dan panah dipasang lewat x-bind, jadi bertahan saat Livewire merender ulang. |
| `modal` | `wire:model` mengikat buka/tutup, padanan `open` + `onOpenChange`; trigger lalu opsional. Event `open-change` (`detail.open`). `actions` menyediakan role `secondary`, `primary`, dan `danger`; tiap action menerima `label`, `attributes`, dan `buttonProps`. Slot `footer` tetap tersedia sebagai override. `x-on:click="close()"` meminta penutupan. `<dialog>`-nya `wire:ignore.self`; ganti `wire:key` bila `variant`/`size` berubah dari server. |

### Sidebar responsif di dalam Drawer

Gunakan komponen `sidebar` yang sama untuk desktop dan viewport sempit agar
isi, profil, status aktif, serta perilaku menu tidak menyimpang. Pada viewport
sempit, `drawer` hanya menjadi shell off-canvas dan `sidebar` ditempatkan di
slot utamanya. Berikan array `items` dan `user` yang sama kepada keduanya:

```blade
{{-- Desktop --}}
<div class="hidden lg:block">
    <x-ceplok::sidebar
        :items="$items"
        :user="$user"
        sticky
        :collapsed="$collapsed"
        wire:collapse="$set('collapsed', $event.detail.collapsed)"
    >
        <x-slot:logo><img src="/logo.svg" alt="Logo"></x-slot:logo>
    </x-ceplok::sidebar>
</div>

{{-- Viewport sempit --}}
<x-ceplok::drawer
    id="menu-aplikasi"
    wire:model="menuOpen"
    position="left"
    size="s"
    aria-label="Menu aplikasi"
>
    <x-ceplok::sidebar
        :items="$items"
        :user="$user"
        :collapsed="false"
        wire:collapse="$set('menuOpen', false)"
        class="h-full min-h-full border-r-0"
    >
        <x-slot:logo><img src="/logo.svg" alt="Logo"></x-slot:logo>
    </x-ceplok::sidebar>
</x-ceplok::drawer>
```

Ketika Drawer diisi lewat slot, renderer menu bawaan `items` milik Drawer
tidak digunakan. Tombol collapse Sidebar sempit dapat ditangkap untuk menutup
Drawer, seperti contoh `wire:collapse` di atas.

```blade
{{-- Filter yang bisa dihapus, terikat ke $filters['aktif'] --}}
<x-ceplok::badge variant="brand" dismissible wire:model.live="filters.aktif">
    Status: Aktif
</x-ceplok::badge>

{{-- Daftar dengan halaman yang tercatat di alamat lewat #[Url] --}}
<x-ceplok::pagination :current-page="$page" :total-pages="$this->totalPages" wire:model.live="page" />
```

Dengan `x-model` (tanpa Livewire), beri juga `:open` sesuai nilai awalnya.

Keadaan Alpine komponen kit bertahan saat Livewire merender ulang. Ekspresi
`x-data`-nya sengaja tidak memuat nilai yang ikut berganti — Alpine
menginisialisasi ulang data yang ekspresinya berubah — jadi fokus, panel
yang terbuka, dan rentang tanggal yang sedang dipilih tidak ikut diulang.

## Tema gelap

Warna komponen berasal dari token semantik, jadi tema gelap cukup mengganti
nilai token lewat atribut `data-theme="dark"`:

- Prop `dark-mode` memasang `data-theme="dark"` pada elemen terluar `card`,
  `hero`, `container`, `drawer`, `sidebar`, `list-view`, `alert`, `toast`,
  `breadcrumb`, `input-field`, `floating-label`, `text-area`, `select`,
  `search`, `checkbox`, `radio`, `toggle`, `clipboard`, `table-of-contents`, dan
  `timeline`. Panel pilihan Select tetap terang, sesuai desain,
  dan Badge status Timeline ikut gelap lewat `dark-mode` Timeline, bukan lewat
  pembungkusnya.
- Komponen tersebut ikut gelap bila salah satu pembungkusnya memakai
  `data-theme="dark"`. Bagian di dalamnya bisa dikembalikan terang dengan
  `data-theme="light"`.
- `table` memakai token `--color-table-*`: `dark-mode` memasang
  `data-theme="dark"`, dan Pagination, Dropdown, serta tombol Filter-nya ikut
  gelap. Badge dan Button theme `gray` di sel ikut gelap otomatis (padanan
  DarkModeContext di React); tombol gray di slot `actions` perlu `dark-mode`
  sendiri, karena Blade merender slot sebelum badan Table. Tombol aksi baris
  outline menjadi putih seperti Button `dark-mode`, sama dengan kit React.
  Kolom otomatis (tanpa `columns`) rata kiri, judul maupun isinya.
- `badge`, `avatar`, `button`, `pagination`, `popover`, `dropdown`,
  `datepicker`, dan `upload` belum berbasis token: `dark-mode` mengganti class
  warnanya langsung, sama seperti di kit React.
- `modal` menerima `dark-mode` sebagai boundary lokal dan tetap dapat mengikuti
  atau di-override oleh `data-theme`. Tema berlaku pada dialog dan Button action
  internal; trigger tetap milik consumer, sama seperti di kit React.

## Ikon

```blade
{{ svg('ceplok-o-bell', 'size-5 text-gray-500') }}   {{-- outline --}}
<x-ceplok-s-bell class="size-5 text-primary-600" />  {{-- solid --}}
<x-brand-github class="size-5" />                     {{-- logo brand --}}
```

`Bell` dari `icons/outline` di React menjadi `ceplok-o-bell`, dan dari
`icons/solid` menjadi `ceplok-s-bell`. Logo brand selalu dekoratif
(`aria-hidden="true"` bawaan); nama brand-nya dibawa label tautan di
sekitarnya. Ikon antarmuka tidak: bila ikon menjadi satu-satunya isi tombol,
beri tombolnya `aria-label`.

## Aksesibilitas

- `button` dengan `icon-only` wajib diberi `aria-label`, begitu pula trigger
  Dropdown yang hanya berisi ikon.
- `drawer` diberi `aria-label`, atau `aria-labelledby` yang menunjuk ke
  judul di slot `header`, supaya dialognya punya nama.
- Elemen form tanpa `label` perlu `aria-label`; Select, Search, dan
  Datepicker meneruskannya ke kontrol yang terlihat.
- `avatar`: `alt` adalah nama pemiliknya. Kosongkan bila nama itu sudah
  tertulis di sebelah avatar, supaya tidak diumumkan dua kali.
- `spinner` diumumkan sebagai `role="status"` berlabel "Loading". Bila ada
  teks pendamping, pasang `aria-hidden="true"`; role dan label-nya ikut
  dilepas.
- Blade mencetak atribut boolean `true` sebagai `nama="nama"`, jadi
  `:aria-pressed="true"` menjadi `aria-pressed="aria-pressed"`, nilai yang
  tidak sah untuk ARIA. Tulis nilai `aria-*` sebagai string, mis.
  `:aria-pressed="$aktif ? 'true' : 'false'"`. Spinner sudah menormalkan
  `aria-hidden`-nya sendiri.

## Menyesuaikan komponen

```bash
php artisan vendor:publish --tag=ceplok-views
```

Salinan komponen masuk ke `resources/views/vendor/ceplok/components`. Berkas
yang diubah menang atas bawaan kit, berkas yang tidak diubah tetap jatuh ke
kit, dan keduanya tetap dikompilasi Blaze. Hapus salinan yang tidak diubah
supaya perbaikan kit berikutnya tetap terbawa.

Blaze dipasang hanya dalam mode compile. Memo dan fold menyimpan atau
membekukan hasil render, sehingga keliru untuk komponen yang membaca state per
request; keduanya baru layak dipasang per komponen setelah diukur.

## Lisensi

MIT. Ikon Flowbite dilisensikan MIT oleh Themesberg; lihat
[resources/svg/flowbite/LICENSE.md](resources/svg/flowbite/LICENSE.md).
