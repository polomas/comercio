<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
    integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
<!--end::Fonts-->
<!--begin::Third Party Plugin(OverlayScrollbars)-->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
    integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
<!--end::Third Party Plugin(OverlayScrollbars)-->
<!--begin::Third Party Plugin(Bootstrap Icons)-->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
<!--end::Third Party Plugin(Bootstrap Icons)-->
<!--begin::Required Plugin(AdminLTE)-->
<link rel="stylesheet" href="{{ asset('admin/css/adminlte.css') }}" />
<style>
    .app-main {
        color: #E0E0E0;
    }
</style>
<!--end::Required Plugin(AdminLTE)-->
<!-- apexcharts -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
    integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous" />
<!-- jsvectormap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
    integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4=" crossorigin="anonymous" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

<link rel="stylesheet" href="{{ asset('admin/css/dataTables.data.dataTablesmin.css') }}" />
<style>
    .dt-buttons .btn-glass-colvis {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff !important;
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 500;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
    }

    .dt-buttons .btn-glass-colvis:hover {
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 6px 18px rgba(255, 215, 0, 0.3);
        transform: scale(1.03);
    }

    div.dt-button-collection {
        background: rgba(30, 30, 30, 0.85) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-radius: 10px !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5) !important;
        color: #fff !important;
        z-index: 3000;
    }


    .button-container {
        position: relative;
        display: inline-block;

    }

    .btn-glass {
        position: relative;
        text-decoration: none;
        z-index: 2;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        padding: 8px 16px;
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-glass:hover {
        background: rgba(255, 255, 255, 0.25);
        box-shadow: 0 6px 24px rgba(255, 215, 0, 0.4);
        /* dorado suave */
        transform: scale(1.05);
        transition: all 0.3s ease;
    }

    .starburst {
        position: absolute;
        top: 50%;
        left: 50%;
        pointer-events: none;
        transform: translate(-50%, -50%);
        z-index: 1;
    }

    .starburst span {
        position: absolute;
        width: 6px;
        height: 6px;
        background: radial-gradient(circle, #48c256, #48c256);
        border-radius: 50%;
        animation: explode 0.6s ease-out forwards;
    }

    @keyframes explode {
        0% {
            transform: scale(1) translate(0, 0);
            opacity: 1;
        }

        100% {
            transform: scale(0.8) translate(var(--x), var(--y));
            opacity: 0;
        }
    }


    #validator {
        background-color: #0f0f0f !important;
        color: #48c256 !important;
    }

    #products {
        background-color: #000 !important;
        color: #fff !important;
    }

    #products th td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #products thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }

    #products th,
    #products td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #products thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    #products tbody tr:hover {
        background-color: #1a1a1a !important;
        transform: scale(1.015);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        z-index: 1;
        position: relative;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateProductStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #48c256 !important;
        text-shadow: 0 0 6px #00f0ff;
    }

    #subadmins {
        background-color: #000 !important;
        color: #fff !important;
    }

    #subadmins th td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #subadmins thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }

    #subadmins th,
    #subadmins td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #subadmins thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    #subadmins tbody tr:hover {
        background-color: #1a1a1a !important;
        transform: scale(1.015);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        z-index: 1;
        position: relative;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateSubadminStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #48c256 !important;
        text-shadow: 0 0 6px #00f0ff;
    }


    #brands {
        background-color: #000 !important;
        color: #fff !important;
    }

    #brands th td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #brands thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }

    #brands th,
    #brands td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #brands thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    #brands tbody tr:hover {
        background-color: #1a1a1a !important;
        transform: scale(1.015);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        z-index: 1;
        position: relative;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateBrandStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #48c256 !important;
        text-shadow: 0 0 6px #00f0ff;
    }


    #banners {
        background-color: #000 !important;
        color: #fff !important;
    }

    #banners th td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #banners thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }

    #banners th,
    #banners td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #banners thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    #banners tbody tr:hover {
        background-color: #1a1a1a !important;
        transform: scale(1.015);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        z-index: 1;
        position: relative;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateBannerStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #48c256 !important;
        text-shadow: 0 0 6px #48c256;
    }
    #coupons {
        background-color: #000 !important;
        color: #fff !important;
    }

    #coupons th td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #coupons thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }

    #coupons th,
    #coupons td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #coupons thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    #coupons tbody tr:hover {
        background-color: #1a1a1a !important;
        transform: scale(1.015);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        z-index: 1;
        position: relative;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateCouponStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #48c256 !important;
        text-shadow: 0 0 6px #48c256;
    }

    #filters {
        background-color: #000 !important;
        color: #fff !important;
    }

    #filters th td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #filters thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }

    #filters th,
    #filters td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #filters thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    #filters tbody tr:hover {
        background-color: #1a1a1a !important;
        transform: scale(1.015);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        z-index: 1;
        position: relative;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateFilterStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #48c256 !important;
        text-shadow: 0 0 6px #48c256;
    }
    #users {
        background-color: #000 !important;
        color: #fff !important;
    }

    #users th td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #users thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }

    #users th,
    #users td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #users thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    #users tbody tr:hover {
        background-color: #1a1a1a !important;
        transform: scale(1.015);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        z-index: 1;
        position: relative;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateUsersStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #48c256 !important;
        text-shadow: 0 0 6px #48c256;
    }
    #currencies {
        background-color: #000 !important;
        color: #fff !important;
    }

    #currencies th td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #currencies thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }

    #currencies th,
    #currencies td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #currencies thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    /* #currencies tbody tr:hover {
        background-color: #1a1a1a !important;
        transform: scale(1.015);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        z-index: 1;
        position: relative;
    } */

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateCurrencyStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #48c256 !important;
        text-shadow: 0 0 6px #48c256;
    }
    #reviews {
        background-color: #000 !important;
        color: #fff !important;
    }

    #reviews th td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #reviews thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }

    #reviews th,
    #reviews td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #reviews thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateReviewsStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #48c256 !important;
        text-shadow: 0 0 6px #48c256;
    }

    /* Fondo negro también en las celdas */
    #categories th,
    #categories td {
        background-color: transparent !important;
        color: #fff !important;
        border-color: #444 !important;
    }

    #categories td {
        border-color: rgba(255, 255, 255, 0.1);
    }

    #categories thead {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid #444;
    }


    /* Encabezado con contraste */
    #categories thead th {
        background-color: #111 !important;
        font-weight: bold;
    }

    /* Hover con efecto premium */
    #categories tbody tr:hover {
        background-color: #1a1a1a !important;
        transform: scale(1.015);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
        z-index: 1;
        position: relative;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .updateCategoryStatus:hover i,
    .fas.fa-edit:hover,
    .btn-delete:hover i {
        color: #00f0ff !important;
        text-shadow: 0 0 6px #00f0ff;
    }

    /* Botón principal */
    /* Botón principal */
    /* Tu estilo, 100% control */
    .dt-buttons .btn-glass-colvis {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff !important;
        padding: 8px 16px;
        border-radius: 10px;
        font-weight: 500;
        backdrop-filter: blur(8px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
    }

    .dt-buttons .btn-glass-colvis:hover {
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 6px 18px rgba(255, 215, 0, 0.3);
        transform: scale(1.03);
    }
</style>


{{-- <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script> --}}
