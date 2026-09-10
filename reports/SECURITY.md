# NeoBaraka güvenlik raporu

Tarih: 10 Eylül 2026

Bu not, sitede alınan önlemleri ve senin yapman gereken iki ayarı özetler. Captcha yok.

## Kayıt kuralı

Sadece `ad.soyad@metu.edu.tr` kabul edilir.

- Olur: `ali.yilmaz@metu.edu.tr`, `ayse.nur-kaya@metu.edu.tr`
- Olmaz: `e123456@metu.edu.tr` (öğrenci numaralı kutu)
- Olmaz: rakam içeren yerel kısım, tek kelime (`yilmaz@metu.edu.tr`), `@gmail.com`

Kayıt oturum açmaz. Önce maildeki bağlantıya tıklanır (`https://neobaraka.com/dogrula/...`).

Mevcut yazarlar otomatik doğrulanmış sayılır; yeni kayıtlar doğrulama ister.

## Mail — senin gireceğin yer

API sunucusu: October CMS backend → **Settings → Mail settings**.

1. Method: SMTP (veya kullandığın sağlayıcı)
2. Host, port, şifreleme, kullanıcı, şifre
3. Sender name / address: örn. `neobaraka` / `noreply@neobaraka.com`
4. Kaydet, bir kayıt dene

Şablonlar plugin’de:

- `livstag.neobaraka::mail.verify` — kayıt doğrulama
- `livstag.neobaraka::mail.reset` — şifre sıfırlama

İsteğe bağlı sunucu `.env`:

```
FRONTEND_URL=https://neobaraka.com
```

Boşsa doğrulama linki `https://neobaraka.com` kabul eder.

Mail ayarı yokken kayıt yine oluşur; bağlantı gitmez. Ayarlayınca “doğrulama mailini yeniden gönder” yeter.

## Kodda alınan önlemler

| Önlem | Ne yapar |
| --- | --- |
| METU ad.soyad e-posta | Öğrenci numaralı kutuyu keser |
| E-posta doğrulama | Token hash’lenir, 24 saat, tek kullanımlık |
| Şifre sıfırlama | Aynı token tablosu, 2 saat |
| Şifre en az 8 karakter | Kayıt, reset, şifre değiştirme |
| JWT 3 gün | Eskiden 7 gün |
| JWT blacklist | Çıkışta jti geçersiz |
| Yazma için doğrulanmış hesap | Entry, mesaj, ek, oy, takip… |
| IP hız sınırı | `/api/` 180 istek / dakika |
| Giriş kilidi | IP 8 / 15 dk, e-posta 5 / 15 dk |
| Kayıt kilidi | IP 3 / saat, e-posta 3 / gün |
| Yeniden gönder / forgot | 3 / saat / IP |
| Yazma kotası | Kullanıcı 40 yazma / saat |
| Yeni hesap | İlk 24 saatte 8 yazma |
| CORS | Yalnızca `neobaraka.com` (debug’da localhost) |
| Başlıklar | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` |
| Yükleme tavanı | 2.5MB (önceki kural duruyor) |
| Entry boyutu | 1–10000 karakter (önceki kural) |

429 yanıtında `Retry-After` ve `code: rate_limited` döner.

## Cloudflare (tavsiye, hesap sende)

DNS’i Cloudflare’a al, proxy (turuncu bulut) açık olsun.

- SSL: Full (strict)
- Bot fight / under attack yalnızca yük artınca
- Görünür captcha kapat; JS challenge yeter
- `/backend` için Access veya IP allowlist düşün

Bu, hacim saldırısını Droplet’e gelmeden keser.

## October backend

`https://api.neobaraka.com/backend` internete açık kalmasın:

- Güçlü yönetici şifresi
- Mümkünse IP kısıtı veya Cloudflare Access
- Kullanıcı kaydında `E-posta doğrulandı` alanını elle doldurabilirsin

## Kontrol listesi

1. Backend’den SMTP kaydet
2. Bir `ad.soyad@metu.edu.tr` ile kayıt ol, mail gelmeli
3. `e123456@metu.edu.tr` kayıt reddedilmeli
4. Doğrulama linki giriş yaptırmalı
5. Cloudflare’ı sen bağla (zorunlu değil, önerilir)

## Bilinçli olarak yapılmayanlar

- reCAPTCHA / hCaptcha
- `plugin:refresh` (veri siler)
- E-posta içeriğini log’a yazmak (token sızmasın)
