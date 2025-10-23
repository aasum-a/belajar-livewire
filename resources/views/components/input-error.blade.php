{{-- 
  1. @props(['for']) 
     Ini "mendaftarkan" properti. Kita bilang ke Blade: 
     "Komponen ini akan nerima variabel bernama 'for'".
--}}
@props(['for'])

{{-- 
  2. @error($for)
     Ini sama kayak @error('name'), tapi sekarang dinamis.
     Dia akan ngecek eror untuk variabel apa pun yang kita
     oper di 'for'.
--}}
@error($for)
    {{-- 
      3. $message adalah variabel bawaan Laravel.
         Kita bisa kasih styling di sini. Kalo nanti mau
         ganti, cukup ganti di 1 file ini.
    --}}
    <div {{ $attributes->merge(['class' => 'text-sm text-red-600']) }} style="color: red; font-size: 0.9em;">
        {{ $message }}
    </div>
@enderror