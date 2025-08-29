<x-mail::message>
# Pesan Baru dari Formulir Kontak Website

Anda telah menerima pesan baru dari website SMAN 3 Babelan.

**Nama:** {{ $details['name'] }}
**Email:** {{ $details['email'] }}
**Subjek:** {{ $details['subject'] }}

---

**Pesan:**

{{ $details['message'] }}

<br>
Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
