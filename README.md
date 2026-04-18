# Livstag.Neobaraka — October CMS Plugin

NeoBaraka (ODTÜ topluluğu için dijital hafıza & sözlük platformu) için backend ve REST API çekirdeği. RainLab Builder konvansiyonuna birebir uygun olarak yapılandırılmıştır (referans: `pilot-ready-pro` plugin).

Eşlik eden ön yüz / endpoint katmanı: `neobaraka-api-theme/`.

## Plugin yapısı

```
livstag/neobaraka/
├── Plugin.php                                        # Builder-style minimal stub
├── plugin.yaml                                       # plugin + permissions + navigation
├── README.md
├── classes/
│   ├── ApiResponse.php
│   └── JwtAuth.php
├── controllers/
│   ├── Users.php          (+ users/        config_list.yaml, config_form.yaml, *.htm)
│   ├── Titles.php         (+ titles/       …)
│   ├── Entries.php        (+ entries/      …)
│   ├── Entryvotes.php     (+ entryvotes/   …)
│   ├── Favorites.php      (+ favorites/    …)
│   ├── Followers.php      (+ followers/    …)
│   ├── Messages.php       (+ messages/     …)
│   └── Notifications.php  (+ notifications/…)
├── lang/
│   ├── en/lang.php
│   └── tr/lang.php
├── models/
│   ├── User.php           (+ user/   fields.yaml, columns.yaml)
│   ├── Title.php          (+ title/  …)
│   ├── Entry.php          (+ entry/  …)
│   ├── EntryVote.php      (+ entryvote/   …)
│   ├── Favorite.php       (+ favorite/    …)
│   ├── Follower.php       (+ follower/    …)
│   ├── Message.php        (+ message/     …)
│   └── Notification.php   (+ notification/…)
└── updates/
    ├── version.yaml
    ├── builder_table_create_livstag_neobaraka_users.php
    ├── builder_table_create_livstag_neobaraka_titles.php
    ├── builder_table_create_livstag_neobaraka_entries.php
    ├── builder_table_create_livstag_neobaraka_entry_votes.php
    ├── builder_table_create_livstag_neobaraka_favorites.php
    ├── builder_table_create_livstag_neobaraka_messages.php
    ├── builder_table_create_livstag_neobaraka_notifications.php
    └── builder_table_create_livstag_neobaraka_followers.php
```

## Kurulum

1. Bu klasörü October CMS kurulumunun `plugins/livstag/neobaraka/` dizinine kopyalayın.
2. (Tavsiye edilir) RainLab.Builder eklentisini etkinleştirin — `plugin.yaml` içerisindeki `permissions:` ve `navigation:` bloklarını okuyup otomatik olarak kayıt eden bileşendir.
3. Migration'ları çalıştırın:
   ```bash
   php artisan october:up
   ```

## Builder konvansiyonu

`plugin.yaml` dosyası `pilot-ready-pro` ile aynı kalıbı izler:

- `plugin:` — eklenti meta bilgileri (lang anahtarlı)
- `permissions:` — tek bir izin: `neobaraka` (tab + label lang anahtarları)
- `navigation:` — `neobaraka` ana menüsü ve aşağıdaki sideMenu girdileri:
  - titles, entries, entryvotes, favorites, users, followers, messages, notifications

`Plugin.php` Builder-style minimaldir; permission/navigation kaydı plugin.yaml üzerinden Builder tarafından yapılır.

## Veritabanı

Tüm tablolar `livstag_neobaraka_` prefix'i ile başlar ve SoftDelete (`deleted_at`) destekler:

| Tablo | İçerik |
| --- | --- |
| `livstag_neobaraka_users` | Yazarlar (Hashable trait → password) |
| `livstag_neobaraka_titles` | Başlıklar (Sluggable trait → slug) |
| `livstag_neobaraka_entries` | Entry'ler |
| `livstag_neobaraka_entry_votes` | Up/Down oylar |
| `livstag_neobaraka_favorites` | Favoriler |
| `livstag_neobaraka_messages` | Özel mesajlar |
| `livstag_neobaraka_notifications` | Bildirimler |
| `livstag_neobaraka_followers` | Takipler |

Unique kısıtlar: `users.username`, `users.email`, `titles.title`, `titles.slug`,
`entry_votes(entry_id,user_id)`, `favorites(user_id,entry_id)`, `followers(follower_id,followed_id)`.

## Backend menü

RainLab Builder, `plugin.yaml` içindeki `navigation:` bloğunu okuyup sol kenarda `NeoBaraka` ana menüsü ve aşağıdaki sideMenu girdilerini açar:

| Menü | URL |
| --- | --- |
| Başlıklar | `/backend/livstag/neobaraka/titles` |
| Entry'ler | `/backend/livstag/neobaraka/entries` |
| Oylar | `/backend/livstag/neobaraka/entryvotes` |
| Favoriler | `/backend/livstag/neobaraka/favorites` |
| Yazarlar | `/backend/livstag/neobaraka/users` |
| Takipler | `/backend/livstag/neobaraka/followers` |
| Mesajlar | `/backend/livstag/neobaraka/messages` |
| Bildirimler | `/backend/livstag/neobaraka/notifications` |

Her menü `neobaraka` izniyle korunur.

## REST API

REST endpoint'leri `neobaraka-api-theme/pages/api/` altında tanımlıdır. JWT (HS256) tabanlı, durumsuz kimlik doğrulama için `classes/JwtAuth.php` kullanılır.
