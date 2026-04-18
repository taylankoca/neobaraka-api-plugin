# Livstag.Neobaraka — October CMS Plugin

NeoBaraka (ODTÜ topluluğu dijital hafıza & sözlük platformu) için backend ve REST API çekirdeği. RainLab Builder ile üretilmiş bir plugin yapısına bire bir uygundur.

Eşlik eden ön yüz / endpoint katmanı: `neobaraka-api-theme/`.

## Plugin yapısı

```
livstag/neobaraka/
├── Plugin.php                              # registerPermissions / registerNavigation
├── plugin.yaml
├── README.md
├── classes/
│   ├── ApiResponse.php                    # API yanıt yardımcıları
│   └── JwtAuth.php                        # JWT issue / decode / blacklist
├── controllers/
│   ├── Users.php                          # Yazarlar - FormController + ListController
│   ├── users/
│   │   ├── config_form.yaml
│   │   ├── config_list.yaml
│   │   ├── config_filter.yaml
│   │   ├── _list_toolbar.htm
│   │   ├── create.htm
│   │   ├── index.htm
│   │   ├── preview.htm
│   │   └── update.htm
│   ├── Titles.php (+ titles/...)
│   ├── Entries.php (+ entries/...)        # moderate_entries izniyle filtrelenir
│   ├── Entryvotes.php (+ entryvotes/...)
│   ├── Favorites.php (+ favorites/...)
│   ├── Messages.php (+ messages/...)
│   ├── Notifications.php (+ notifications/...)
│   └── Followers.php (+ followers/...)
├── lang/
│   ├── en/lang.php                        # İngilizce metinler
│   └── tr/lang.php                        # Türkçe metinler
├── models/
│   ├── User.php                           # password mutator + Validation trait
│   ├── user/
│   │   ├── fields.yaml                    # Backend form tanımı
│   │   ├── columns.yaml                   # Liste kolonları
│   │   └── scopes.yaml                    # Filter widget alanları
│   ├── Title.php                          # Sluggable trait
│   ├── title/...
│   ├── Entry.php (+ entry/...)
│   ├── EntryVote.php (+ entryvote/...)
│   ├── Favorite.php (+ favorite/...)
│   ├── Message.php (+ message/...)
│   ├── Notification.php (+ notification/...)
│   └── Follower.php (+ follower/...)
└── updates/
    ├── version.yaml
    ├── create_users_table.php
    ├── create_titles_table.php
    ├── create_entries_table.php
    ├── create_entry_votes_table.php
    ├── create_favorites_table.php
    ├── create_messages_table.php
    ├── create_notifications_table.php
    └── create_followers_table.php
```

## Kurulum

1. Bu klasörü October CMS kurulumunun `plugins/livstag/neobaraka/` dizinine kopyalayın.
2. Migration'ları çalıştırın:
   ```bash
   php artisan october:up
   ```
3. (Opsiyonel) `neobaraka-api-theme/` klasörünü `themes/neobaraka/` olarak kopyalayıp aktif edin:
   ```bash
   php artisan theme:use neobaraka
   ```
4. Backend dilini Türkçe yapmak için: backend → `Settings → Administrators` üzerinden kullanıcının dilini `tr` seçin.

## Backend menü yapısı

Sol kenarda `NeoBaraka` ana menüsü ve aşağıdaki alt menüler açılır:

| Alt menü        | İzin                                  | Rota                                 |
| --------------- | ------------------------------------- | ------------------------------------ |
| Başlıklar       | `livstag.neobaraka.access_titles`     | `/backend/livstag/neobaraka/titles`        |
| Entry'ler       | `livstag.neobaraka.access_entries`    | `/backend/livstag/neobaraka/entries`       |
| Oylar           | `livstag.neobaraka.access_votes`      | `/backend/livstag/neobaraka/entryvotes`    |
| Favoriler       | `livstag.neobaraka.access_favorites`  | `/backend/livstag/neobaraka/favorites`     |
| Yazarlar        | `livstag.neobaraka.access_users`      | `/backend/livstag/neobaraka/users`         |
| Takipler        | `livstag.neobaraka.access_followers`  | `/backend/livstag/neobaraka/followers`     |
| Mesajlar        | `livstag.neobaraka.access_messages`   | `/backend/livstag/neobaraka/messages`      |
| Bildirimler     | `livstag.neobaraka.access_notifications` | `/backend/livstag/neobaraka/notifications` |

Ek izinler:
- `livstag.neobaraka.moderate_entries` — başkasının entry'lerini düzenleme/silme.
- `livstag.neobaraka.access_settings` — ayarlar (gelecek sürüm).

## Veritabanı şeması

`database-design.md` ile birebir eşleşir. Tüm tablolar `livstag_neobaraka_` prefix'i ile başlar:

`livstag_neobaraka_users`, `_titles`, `_entries`, `_entry_votes`, `_favorites`, `_messages`, `_notifications`, `_followers`.

Tüm tablolar `created_at` + nullable `updated_at` içerir; çift eşleşmeleri engelleyen unique constraint'ler şunlardır:

- `entry_votes(entry_id, user_id)`
- `favorites(user_id, entry_id)`
- `followers(follower_id, followed_id)`
- `users.username`, `users.email`, `titles.title`, `titles.slug`

## REST API

Tüm REST endpoint'leri `neobaraka-api-theme/pages/api/` altında tanımlıdır. Temel URL öneki: `/api/v1`. Detaylı liste için projenin kök `README.md` dosyasına bakın.

## Modeller

Tüm modeller `October\Rain\Database\Traits\Validation` trait'ini kullanır; `$rules` dizisi backend formundan ve API'dan gelen save işlemlerinde otomatik çalışır.

`Title` modeli ek olarak `Sluggable` trait'i ile `title → slug` otomatik üretimi yapar.

`User::setPasswordAttribute()`, backend formundaki `password` alanını alıp otomatik olarak `Hash::make()` ile `password_hash` kolonuna yazar; alan boş bırakılırsa mevcut parola korunur.
