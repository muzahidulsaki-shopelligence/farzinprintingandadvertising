@extends('layouts.admin.app')

@section('title', translate('custom_order_list'))

@section('content')
    <div class="content container-fluid">

        {{-- Header --}}
        <div class="mb-4">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img width="20"
                     src="{{ dynamicAsset(path: 'public/assets/back-end/img/customer.png') }}"
                     alt="">
                {{ translate('custom_order_message') }}
                <span class="badge badge-soft-dark radius-50">
                    {{ $totalOrders }}
                </span>
            </h2>
        </div>


        {{-- Filters --}}
        <div class="card mb-4">
            <div class="card-body">

                <form action="{{ url()->current() }}" method="GET">

                    <div class="row align-items-end g-4">

                        {{-- Date --}}
                        <div class="col-md-5">

                            <label class="form-label">
                                {{ translate('Order_Date') }}
                            </label>

                            <div class="position-relative">

                                <span class="fi fi-sr-calendar icon-absolute-on-right cursor-pointer"></span>

                                <input
                                    type="text"
                                    name="joining_date"
                                    class="js-daterangepicker-with-range form-control cursor-pointer"
                                    value="{{ request('joining_date') }}"
                                    placeholder="{{ translate('Select_Date') }}"
                                    autocomplete="off"
                                    readonly
                                >

                            </div>

                        </div>


                        {{-- Search --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                {{ translate('Search') }}
                            </label>

                            <input
                                type="text"
                                name="searchValue"
                                class="form-control"
                                value="{{ request('searchValue') }}"
                                placeholder="{{ translate('Search_by_Name_or_Phone') }}"
                            >

                        </div>


                        {{-- Buttons --}}
                        <div class="col-md-3">

                            <label class="d-md-block">&nbsp;</label>

                            <div class="d-flex gap-3 justify-content-end">

                                <a
                                    href="{{ route('admin.customer.custom-orders') }}"
                                    class="btn btn-secondary btn-block"
                                >
                                    {{ translate('reset') }}
                                </a>

                                <button
                                    type="submit"
                                    class="btn btn-primary btn-block"
                                >
                                    {{ translate('Filter') }}
                                </button>

                            </div>

                        </div>

                    </div>

                </form>

            </div>
        </div>



        {{-- Custom Orders --}}
        <div class="card">

            <div class="card-body">

                {{-- Table Header --}}
                <div class="d-flex flex-wrap justify-content-between gap-3 align-items-center mb-4">

                    <h3 class="mb-0">

                        {{ translate('custom_order_list') }}

                        <span class="badge badge-info text-bg-info">
                            {{ $totalOrders }}
                        </span>

                    </h3>


                    <div class="d-flex gap-3 align-items-center flex-wrap">

                        {{-- Search --}}
                        <form action="{{ url()->current() }}" method="GET">

                            <div class="form-group">

                                <div class="input-group">

                                    <input
                                        type="hidden"
                                        name="joining_date"
                                        value="{{ request('joining_date') }}"
                                    >

                                    <input
                                        id="datatableSearch_"
                                        type="search"
                                        name="searchValue"
                                        class="form-control"
                                        placeholder="{{ translate('Search_by_Name_or_Phone') }}"
                                        aria-label="Search orders"
                                        value="{{ request('searchValue') }}"
                                    >

                                    <div class="input-group-append search-submit">

                                        <button type="submit">
                                            <i class="fi fi-rr-search"></i>
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>



                {{-- Table --}}
                <div class="table-responsive datatable-custom">

                    <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100">

                        <thead class="thead-light thead-50 text-capitalize">

                            <tr>

                                <th>
                                    {{ translate('SL') }}
                                </th>

                                <th>
                                    {{ translate('date') }}
                                </th>

                                <th>
                                    {{ translate('customer_name') }}
                                </th>

                                <th>
                                    {{ translate('phone') }}
                                </th>

                                <th>
                                    {{ translate('city') }}
                                </th>

                                <th>
                                    {{ translate('address') }}
                                </th>

                                <th>
                                    {{ translate('message') }}
                                </th>

                                <th class="text-center">
                                    {{ translate('action') }}
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        @foreach($custom_orders as $key => $order)

                            <tr>

                                {{-- SL --}}
                                <td>

                                    @if(method_exists($custom_orders, 'firstItem'))

                                        {{ $custom_orders->firstItem() + $key }}

                                    @else

                                        {{ $key + 1 }}

                                    @endif

                                </td>


                                {{-- Date --}}
                                <td>

                                    {{ $order->created_at?->format('d M, Y') }}

                                </td>


                                {{-- Name --}}
                                <td>

                                    <strong>
                                        {{ $order->name }}
                                    </strong>

                                </td>


                                {{-- Phone --}}
                                <td>

                                    <a
                                        class="text-dark text-hover-primary"
                                        href="tel:{{ $order->phone }}"
                                    >
                                        {{ $order->phone }}
                                    </a>

                                </td>


                                {{-- City --}}
                                <td>

                                    {{ $order->city }}

                                </td>


                                {{-- Address --}}
                                <td>

                                    <label class="text-dark text-hover-primary">

                                        {{ $order->address ?? 'No Address Found' }}

                                    </label>

                                </td>


                                {{-- Message --}}
                                <td>

                                    @if($order->message)

                                        <span
                                            title="{{ $order->message }}"
                                        >
                                            {{ Str::limit($order->message, 40) }}
                                        </span>

                                    @else

                                        <span class="text-muted">
                                            No Message
                                        </span>

                                    @endif

                                </td>


                                {{-- Action --}}
                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Delete --}}
                                        <a
                                            title="{{ translate('delete') }}"
                                            class="btn btn-outline-danger delete icon-btn delete-data"
                                            href="javascript:"
                                            data-id="custom-order-{{ $order->id }}"
                                        >

                                            <i class="fi fi-rr-trash"></i>

                                        </a>

                                    </div>


                                    {{-- Delete Form --}}
                                    <form
                                        action="{{ route('admin.customer.delete-custom-orders', [$order->id]) }}"
                                        method="post"
                                        id="custom-order-{{ $order->id }}"
                                    >

                                        @csrf
                                        @method('delete')

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>



                {{-- Pagination --}}
                @if(method_exists($custom_orders, 'links'))

                    <div class="table-responsive mt-4">

                        <div class="px-4 d-flex justify-content-lg-end">

                            {!! $custom_orders->links() !!}

                        </div>

                    </div>

                @endif


                {{-- Empty --}}
                @if(count($custom_orders) == 0)

                    @include(
                        'layouts.admin.partials._empty-state',
                        [
                            'text' => 'no_custom_order_found',
                            'image' => 'default'
                        ]
                    )

                @endif

            </div>

        </div>

    </div>
@endsection


@push('script')

<script type="text/javascript">

    changeInputTypeForDateRangePicker(
        $('input[name="joining_date"]')
    );

</script>

@endpush