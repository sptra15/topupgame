@extends('layouts.admin')

@section('content')

<section>

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-10">

        <div>

            <h1 class="text-5xl font-black mb-4">
                Customers
            </h1>

            <p class="text-gray-400 text-lg">
                Kelola seluruh data customer website.
            </p>

        </div>

    </div>

    {{-- Filters --}}
    <div class="bg-slate-900 border border-white/10 rounded-[40px] p-6 mb-8">

        <div class="grid md:grid-cols-4 gap-5">

            @include('components.forms.input',[
                'label' => 'Search User',
                'name' => 'search',
                'placeholder' => 'Cari customer'
            ])

            @include('components.forms.select',[
                'label' => 'Membership',
                'name' => 'membership'
            ])

                <option>Semua</option>
                <option>Bronze</option>
                <option>Gold</option>
                <option>Platinum</option>

            @endinclude

            @include('components.forms.select',[
                'label' => 'Status',
                'name' => 'status'
            ])

                <option>Active</option>
                <option>Banned</option>
                <option>Suspended</option>

            @endinclude

            @include('components.forms.input',[
                'label' => 'Tanggal Join',
                'name' => 'join_date',
                'type' => 'date'
            ])

        </div>

    </div>

    {{-- Customers Table --}}
    @include('components.tables.user-table')

</section>

@endsection