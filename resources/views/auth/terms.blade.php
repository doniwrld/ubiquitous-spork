<x-shop.layout title="Syarat & Ketentuan" :nav="false" :wide="false" :auth="true">
    <div class="md:grid md:min-h-dvh md:grid-cols-2">
        <x-shop.auth-brand />

        <div>
            <x-shop.page-header title="Syarat & Ketentuan" :back="route('register')" />

            <div class="space-y-5 px-5 pb-10 text-sm text-neutral-600 md:mx-auto md:w-full md:max-w-2xl md:px-8">
        <p>Ini teks contoh untuk prototipe tugas. Bukan dokumen hukum yang berlaku.</p>

        <section>
            <h2 class="text-sm font-bold text-neutral-900">Syarat belanja</h2>
            <p class="mt-1">Pesanan diproses oleh UMKM yang tercantum di halaman produk. Harga, stok, dan estimasi kirim di aplikasi ini adalah data contoh.</p>
        </section>

        <section id="privasi">
            <h2 class="text-sm font-bold text-neutral-900">Kebijakan Privasi</h2>
            <p class="mt-1">Nama, email, nomor WhatsApp, dan kata sandi hanya disimpan di sesi peramban untuk demo. Tidak ada akun yang dikirim ke server lain.</p>
        </section>
            </div>
        </div>
    </div>
</x-shop.layout>
