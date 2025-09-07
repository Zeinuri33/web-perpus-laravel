@extends('layout.sidebarnavbar')
@section('admin-konten')

{{-- content --}}
<!--begin::Main-->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                <!--begin::Page title-->
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <!--begin::Title-->
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">Rekap Absen Harian</h1>
                    <!--end::Title-->
                    <!--begin::Breadcrumb-->
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">
                            <a href="/admin/home" class="text-muted text-hover-primary">Beranda</a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item">
                            <span class="bullet bg-gray-500 w-5px h-2px"></span>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="breadcrumb-item text-muted">Rekap</li>
                        <!--end::Item-->
                    </ul>
                    <!--end::Breadcrumb-->
                </div>
                <!--end::Page title-->
            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->
		<div id="kt_app_content" class="app-content flex-column-fluid">
			<!--begin::Content container-->
			<div id="kt_app_content_container" class="app-container container-xxl">
                <!--begin: Statistics Widget 6-->
                <div class="card mb-5 mb-xl-10">
                    <!--begin::Body-->
                    <div class="card-body py-10">
                        <div class="text-gray-900 fw-bold fs-2 mb-4">Rekap Absensi Khidmah Perpustakaan Ibrahimy {{ Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</div>
                        <div class="d-flex flex-wrap">
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6">
                                <div class="fw-semibold fs-6 text-gray-600">Hadir</div>
                                <div class="d-flex align-items-center">
                                    <i class="ki-outline ki-simcard fs-3 text-success me-2"></i>
                                    <div class="fs-2 fw-bold counted" data-kt-countup="true" data-kt-countup-value="{{ $jumlahHadir }}">{{ $jumlahHadir }}</div>
                                </div>
                                <div class="text-muted fs-7 mt-1">{{ $persentase }}% dari {{ $totalAnggota }} anggota</div>
                            </div>
                            <!--end::Stat-->
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6">
                                <div class="fw-semibold fs-6 text-gray-600">Tanpa Keterangan</div>
                                <div class="d-flex align-items-center">
                                    <i class="ki-outline ki-simcard-2 fs-3 text-danger me-2"></i>
                                    <div class="fs-2 fw-bold counted" data-kt-countup="true"
                                         data-kt-countup-value="{{ $jumlahTanpaKeterangan }}">
                                        {{ $jumlahTanpaKeterangan }}
                                    </div>
                                </div>
                                <div class="text-muted fs-7 mt-1">{{ $persentaseTanpaKeterangan }}% dari {{ $totalAnggota }} anggota</div>
                            </div>
                            <!--end::Stat-->
                            <!--begin::Stat-->
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6">
                                <div class="fw-semibold fs-6 text-gray-600">Izin</div>
                                <div class="d-flex align-items-center">
                                    <i class="ki-outline ki-profile-user fs-3 text-primary me-2"></i>
                                    <div class="fs-2 fw-bold counted" data-kt-countup="true" data-kt-countup-value="{{ $jumlahIzin }}">
                                        {{ $jumlahIzin }}
                                    </div>
                                </div>
                                <div class="text-muted fs-7 mt-1">{{ $persentaseIzin }}% dari {{ $totalAnggota }} anggota</div>
                            </div
                            <!--end::Stat-->
                        </div>
                    </div>
                    <!--end::Body-->
                </div>
                <!--end: Statistics Widget 6-->
                <!--begin::Products-->
                <div class="card card-flush">
                    <!--begin::Card header-->
                    <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                        <!--begin::Card title-->
                        <div class="card-title">
                            <!--end::Button filter-->
                            <a href="admin/rekap-mingguan" class="btn btn-success me-4">Perminggu</a>
                            <a href="admin/rekap-bulanan" class="btn btn-warning me-4">Perbulan</a>
                            <a href="admin/rekap-laporan" class="btn btn-danger me-4" target="_blank">
                                 <i class="ki-outline ki-down-square fs-2"></i> Cetak
                             </a>
                            <!--end::Button filter-->
                        </div>
                        <!--end::Card title-->
                        <!--begin::Card title-->
                        <div class="card-toolbar d-flex justify-content-end align-items-center gap-2">
                            <form action="{{ route('rekap.harian') }}" method="GET" class="d-flex align-items-center gap-2">
                                <input class="form-control mw-150px" type="date" name="tanggal" value="{{ $tanggal }}">
                                <button class="btn fw-bold btn-primary">Filter</button>
                            </form>
                        </div>
                        <!--end::Card title-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <table class="table align-middle table-striped table-row-dashed fs-6 gy-5" id="kt_table_users">
                            <thead class="fw-bold fs-5 bg-primary">
                                <tr class="text-start text-white fw-bold fs-7 text-uppercase gs-0">
                                    <th class="rounded-start ps-4 min-w-125px">Nama</th>
                                    <th class="text-center min-w-125px">Tanggal</th>
                                    <th class="text-center min-w-125px">Jam Masuk</th>
                                    <th class="text-center min-w-125px">Shift</th>
                                    <th></th>
                                    <th></th>
                                    <th class="text-center min-w-10px rounded-end">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 fw-semibold">
                            @foreach ( $rekap as $shift => $absens )
                                @forelse ( $absens as $absen )
                                <tr>
                                    <td class="ps-4">{{ $absen['nik'] }} - {{ $absen['nama'] }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($absen['tanggal'])->isoFormat('dddd, D MMMM Y') }}</td>
                                    <td class="text-center">
                                        {{ $absen['jam_masuk'] ?? '-' }}
                                    </td>
                                    <td class="text-center">{{ $absen['shift'] }}</td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-center">
                                        {{ $absen['keterangan'] ?? '-' }}
                                    </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="7" class="text-center">No data available in data</td></tr>
                                    @endforelse
                                @endforeach
                                </tbody>
                            </table>
                        <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Products-->
				<!--end::Navbar-->
			</div>
			<!--end::Content container-->
		</div>
		<!--end::Content-->
    </div>
    <!--end::Content wrapper-->
    <!--begin::Footer-->
    @include('layout.footer')
    <!--end::Footer-->
</div>
<!--end:::Main-->

@endsection
