
<x-app-layout>

    <x-slot name="header">
        <div class="eventify-header">
            <h2>Profil Pengunjung</h2>
            <p>Kelola informasi akun Eventify kamu.</p>
        </div>
    </x-slot>

    <style>
        body {
            background: #f7f4fb !important;
            font-family: "Times New Roman", serif;
        }

        .eventify-profile {
            max-width: 850px;
            margin: auto;
            padding: 35px 20px 60px;
            color: #443957;
        }

        .eventify-header h2 {
            color: #70569e;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .eventify-header p {
            color: #81768e;
            font-size: 15px;
            margin: 0;
        }

        .eventify-section {
            padding: 25px 0;
            border-bottom: 1px solid #ded5eb;
        }

        .eventify-section h3 {
            color: #70569e;
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .eventify-section p {
            color: #81768e;
        }

        .eventify-profile input:not([type="checkbox"]):not([type="radio"]),
        .eventify-profile select {
            border: 1px solid #d8cde8 !important;
            border-radius: 8px !important;
            padding: 10px 13px !important;
            background: #fff !important;
            color: #443957 !important;
            width: 100%;
            max-width: 100%;
        }

        .eventify-profile input:focus {
            border-color: #9278bd !important;
            box-shadow: 0 0 0 3px rgba(146, 120, 189, .15) !important;
            outline: none;
        }

        .eventify-profile label {
            color: #55476b !important;
            font-weight: 600;
        }

        .eventify-profile button[type="submit"] {
            background: #765ba5 !important;
            color: white !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 9px 22px !important;
            font-weight: bold;
            transition: .2s;
        }

        .eventify-profile button[type="submit"]:hover {
            background: #60458f !important;
        }

        .eventify-profile .delete-section button[type="submit"] {
            background: #c94f61 !important;
        }

        .eventify-profile .delete-section button[type="submit"]:hover {
            background: #a93649 !important;
        }

        .eventify-profile .text-gray-600,
        .eventify-profile .text-gray-500 {
            color: #81768e !important;
        }

        .eventify-profile .bg-gray-800 {
            background: #765ba5 !important;
        }

        @media (max-width: 640px) {
            .eventify-profile {
                padding: 20px 18px 40px;
            }

            .eventify-section {
                padding: 22px 0;
            }
        }
    </style>

    <div class="eventify-profile">

        <section class="eventify-section">
            <h3>Informasi Profil</h3>
            <p>Perbarui nama dan alamat email akun kamu.</p>

            <div class="mt-4">
                @include('profile.partials.update-profile-information-form')
            </div>
        </section>

        <section class="eventify-section">
            <h3>Ubah Password</h3>
            <p>Gunakan password yang aman untuk melindungi akun kamu.</p>

            <div class="mt-4">
                @include('profile.partials.update-password-form')
            </div>
        </section>

        <section class="eventify-section delete-section">
            <h3 style="color: #c94f61;">Hapus Akun</h3>
            <p>Hapus akun jika memang sudah tidak ingin menggunakan Eventify.</p>

            <div class="mt-4">
                @include('profile.partials.delete-user-form')
            </div>
        </section>

        <div class="text-center mt-4">
            <a href="{{ route('dashboard') }}"
               style="color:#765ba5; text-decoration:none; font-weight:bold;">
                ← Kembali ke Dashboard
            </a>
        </div>

    </div>

</x-app-layout>
