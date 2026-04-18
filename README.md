# Livstag.Neobaraka - October CMS Plugin

NeoBaraka (ODTÜ topluluğu dijital hafıza & sözlük platformu) için backend çekirdeği.

Eşlik eden ön yüz/endpoint katmanı: `neobaraka-api-theme/`.

## Kurulum

1. Bu klasörü (`livstag/neobaraka/`) October CMS kurulumunuzun `plugins/` dizini altına kopyalayın:
   ```
   plugins/livstag/neobaraka/
   ```
2. Veritabanı migration'larını çalıştırın:
   ```
   php artisan october:migrate
   ```
3. `neobaraka-api-theme/` klasörünü `themes/neobaraka/` olarak kopyalayın ve aktif tema yapın:
   ```
   php artisan theme:use neobaraka
   ```

## İçerik

- `Plugin.php` – October CMS plugin giriş noktası.
- `classes/JwtAuth.php` – HS256 JWT üretimi, doğrulaması, blacklist.
- `classes/ApiResponse.php` – Standart JSON yanıt yardımcıları.
- `models/` – User, Title, Entry, EntryVote, Favorite, Message, Notification, Follower.
- `updates/` – Veritabanı migration'ları (tüm tablolar `livstag_neobaraka_` prefix'i ile).

## Veritabanı Şeması

Şema detayları için projenin kök dizinindeki `database-design.md` dosyasına bakın. Migration'lar bu dokümandaki tasarımı birebir uygular.

## Endpoint'ler

Tüm REST endpoint'leri tema katmanında (`neobaraka-api-theme/pages/api/`) tanımlıdır. Temel URL öneki: `/api/v1`.

| Metod  | URL                                    | Açıklama                       |
| ------ | -------------------------------------- | ------------------------------ |
| POST   | `/api/v1/auth/signup`                  | Yeni yazar kaydı               |
| POST   | `/api/v1/auth/login`                   | Giriş (JWT)                    |
| POST   | `/api/v1/auth/logout`                  | Çıkış (token blacklist)        |
| PUT    | `/api/v1/auth/password`                | Şifre değiştir                 |
| GET    | `/api/v1/me`                           | Mevcut kullanıcı profili       |
| PATCH  | `/api/v1/me`                           | Profil güncelle                |
| GET    | `/api/v1/titles?q=`                    | Başlık listele/ara             |
| POST   | `/api/v1/titles`                       | Yeni başlık aç                 |
| GET    | `/api/v1/titles/:id\|:slug`            | Başlık ve entry'leri           |
| POST   | `/api/v1/titles/:id/entries`           | Başlığa entry gir              |
| GET    | `/api/v1/entries/popular`              | Popüler entry'ler              |
| POST   | `/api/v1/entries/:id/vote`             | Upvote/downvote                |
| DELETE | `/api/v1/entries/:id/vote`             | Oyu kaldır                     |
| POST   | `/api/v1/entries/:id/favorite`         | Favoriye ekle                  |
| DELETE | `/api/v1/entries/:id/favorite`         | Favoriden çıkar                |
| GET    | `/api/v1/users/:username`              | Kullanıcı profili              |
| POST   | `/api/v1/users/:username/follow`       | Takip et                       |
| DELETE | `/api/v1/users/:username/follow`       | Takibi bırak                   |
| GET    | `/api/v1/messages`                     | Mesaj kutusu                   |
| GET    | `/api/v1/messages/:username`           | Sohbet geçmişi                 |
| POST   | `/api/v1/messages/:username`           | Mesaj gönder                   |
| GET    | `/api/v1/notifications`                | Bildirim listesi               |
| POST   | `/api/v1/notifications`                | Tüm bildirimleri okundu işaretle |

## Kimlik Doğrulama

HS256 JWT (paylaşılan gizli: `config('app.key')`). Token başlığı:

```
Authorization: Bearer <token>
```

Logout sırasında token'ın `jti` değeri cache'e yazılır; kalan TTL süresince geçersiz sayılır.
