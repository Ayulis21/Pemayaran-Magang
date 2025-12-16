<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nerko+One&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- DataTables CSS -->
    <style>
        .below-minimum {
            color: red;
        }
        
        .not-passed {
            background-color: rgba(255, 0, 0, 0.1);
        }
    </style>

    <style>
        *{
            font-weight: 600;
        }
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            width: 100%;
        }
        .btn-primary {
            background-color: #56b0c5 !important; /* Change to your desired color */
            border-color: #56b0c5 !important;
        }

        .btn-primary:hover {
            background-color: #4b99ab !important;
            border-color: #4b99ab !important;
        }

        .btn-primary:active, 
        .btn-primary:focus {
            background-color: #4b99ab !important;
            border-color: #4b99ab !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 87, 51, 0.5) !important;
        }

        .text-primary {
            --bs-text-opacity: 1;
            color: #ff5733 !important;
        }
        .poppins-thin {
          font-family: "Poppins", sans-serif;
          font-weight: 100;
          font-style: normal;
        }

        .poppins-extralight {
          font-family: "Poppins", sans-serif;
          font-weight: 200;
          font-style: normal;
        }

        .poppins-light {
          font-family: "Poppins", sans-serif;
          font-weight: 300;
          font-style: normal;
        }

        .poppins-regular {
          font-family: "Poppins", sans-serif;
          font-weight: 400;
          font-style: normal;
        }

        .poppins-medium {
          font-family: "Poppins", sans-serif;
          font-weight: 500;
          font-style: normal;
        }

        .poppins-semibold {
          font-family: "Poppins", sans-serif;
          font-weight: 600;
          font-style: normal;
        }

        .poppins-bold {
          font-family: "Poppins", sans-serif;
          font-weight: 700;
          font-style: normal;
        }

        .poppins-extrabold {
          font-family: "Poppins", sans-serif;
          font-weight: 800;
          font-style: normal;
        }

        .poppins-black {
          font-family: "Poppins", sans-serif;
          font-weight: 900;
          font-style: normal;
        }

        .poppins-thin-italic {
          font-family: "Poppins", sans-serif;
          font-weight: 100;
          font-style: italic;
        }

        .poppins-extralight-italic {
          font-family: "Poppins", sans-serif;
          font-weight: 200;
          font-style: italic;
        }

        .poppins-light-italic {
          font-family: "Poppins", sans-serif;
          font-weight: 300;
          font-style: italic;
        }

        .poppins-regular-italic {
          font-family: "Poppins", sans-serif;
          font-weight: 400;
          font-style: italic;
        }

        .poppins-medium-italic {
          font-family: "Poppins", sans-serif;
          font-weight: 500;
          font-style: italic;
        }

        .poppins-semibold-italic {
          font-family: "Poppins", sans-serif;
          font-weight: 600;
          font-style: italic;
        }

        .poppins-bold-italic {
          font-family: "Poppins", sans-serif;
          font-weight: 700;
          font-style: italic;
        }

        .poppins-extrabold-italic {
          font-family: "Poppins", sans-serif;
          font-weight: 800;
          font-style: italic;
        }

        .poppins-black-italic {
          font-family: "Poppins", sans-serif;
          font-weight: 900;
          font-style: italic;
        }
    </style>
    <?php if(isset($user->id)): ?>
    <style>
        body {
            display: flex;
            position: relative;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #D9D9D9;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            transition: 0.3s;
            z-index: 1000;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            padding: 10px 25px;
            text-decoration: none;
            color: white;font-weight: bold;
            border-bottom: 1px solid #4b9caf;
        }
        .sidebar a:hover {
            background-color: #4b9caf;
        }
        .sidebar h4 a:hover{
            background-color: black !important;
        }
        .sidebar i {
            margin-right: 10px;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
            width: 100%;
        }
        .menu-toggle {
            display: none;
            position: fixed;
            top: 2px;
            left: 6px;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            z-index: 1100;
            background: #56b0c5;
            border-radius: 50%;
            width: 48px;
            height: 48px;
        }
        .backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 900;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
                position: fixed;
            }
            .content {
                margin-left: 0;
            }
            .menu-toggle {
                display: block;
            }
        }
        div.dt-container div.dt-layout-row div.dt-layout-cell{
            overflow: auto;
        }
        body{
            overflow-x: hidden;
        }
        /* Navbar Top */
        .top-navbar {
            background-color: #4b99ab !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 0.5rem 0;
            position: fixed;
            top: 0;
            z-index: 1030;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
        }

        @media (max-width: 991.98px) {
            .top-navbar {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        /* Adjust content margin when navbar is present */
        body {
            padding-top: 56px;
        }

        @media (min-width: 992px) {
            body {
                padding-top: 0;
            }
            .content {
                margin-left: 250px;
                padding-top: 20px;
            }
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #56b0c5;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 0;
            transition: 0.3s;
            z-index: 1040;
            overflow: auto;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
            width: calc(100% - 250px);
            margin-top: 0;
        }

        @media (max-width: 991.98px) {
            body {
                padding-top: 56px;
            }
            .sidebar {
                top: 52px;
                height: calc(100vh - 52px);
            }
            .content {
                margin-left: 0;
                width: 100%;
            }
        }

/*        style for archives status*/
        .revision-none{
            background-color: lightgray;
            color: gray !important;
            padding: 5px;
            border-radius: 5px;
            justify-content: center;
            font-size: 14px;
        }
        .revision-pending{
            background-color: #2f8aff;
            color: white !important;
            padding: 5px;
            border-radius: 5px;
            justify-content: center;
            font-size: 14px;
        }
        .revision-rejected{
            background-color: #ff4a4a;
            color: white;
            padding: 5px;
            border-radius: 5px;
            justify-content: center;
            font-size: 14px;
        }
        .revision-finished{
            background-color: #31cb31;
            color: white;
            padding: 5px;
            border-radius: 5px;
            justify-content: center;
            font-size: 14px;
        }
    </style>
    <?php endif ?>
    <style>

      table.dataTable thead {
        background-color: #d9d9d9;
        color: #000000;
      }

      table.dataTable tbody tr:nth-child(even) {
        background-color: #f4f4f4;
      }

      table.dataTable tbody tr:hover {
        background-color: #eaeaea;
      }

      table.dataTable td, table.dataTable th {
        padding: 10px 14px;
        border: 1px solid #ddd;
      }

      table.dataTable tr{
      	border-color: transparent !important;
      }

      .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #ccc;
        padding: 6px;
        border-radius: 4px;
      }

      .card-title{
        margin-bottom: 0 !important;
      }
    	.sticky-left{
    		position: sticky !important;
    		left: 63px !important;
    		z-index: 1;
            backdrop-filter: blur(50px);
    	}
    	thead tr th.sticky-left{
    		background: #d9d9d9;
    	}
    	.sticky-left-number{
    		left: 0 !important;
    	}
        .form-sub-title{
            margin-bottom: 15px;
            border-left: 5px solid lightgray;
            padding-left: 8px;
            font-size: 18px;
        }
        .form-sub-input{
            margin-left: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 15px;
            border-bottom: 1px solid gainsboro;
            padding-bottom: 15px;
        }
        .form-sub-input input{
            height: 12px;
            width: 12px;
            margin-top: 3px;
        }
        .form-sub-input label{
            font-size: 13px !important;
        }
        .container, .container-fluid, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl{
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        td, td, th {
          white-space: nowrap;
          vertical-align: top;
        }
        td *{
            white-space: nowrap;
        }
        th *{
            white-space: nowrap;
        }
        .active{
            background: #1cd51c;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            min-width: 100px !important;
            display: block;
            text-align: center;
        }
        .nonactive{
            background: #f75d5d;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            min-width: 100px !important;
            display: block;
            text-align: center;
        }
        .pending{
            background: #ff8c45;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            min-width: 100px !important;
            display: block;
            text-align: center;
        }
    </style>


</head>
<body class="poppins-thin">
    <body class="poppins-thin">
    <!-- Navbar Baru -->
    <nav class="top-navbar navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <button class="menu-toggle d-lg-none me-2" onclick="toggleMenu()">
                <i class="bi bi-list"></i>
            </button>
            
            <?php if(isset($user)): ?>
            <div class="ms-auto d-flex align-items-center">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="me-2 text-end d-none d-sm-block">
                            <div class="text-white fw-bold poppins-semibold">Hi, <?= $user->name ?>!</div>
                            <div class="small text-white text-capitalize">( <?= $user->role ?> )</div>
                        </div>
                        <div class="user-avatar text-white">
                            <i class="bi bi-person-circle fs-3"></i>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                        <li><a class="dropdown-item" href="{{ url('/profile') }}"><i class="bi bi-person me-2"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ url('/logout') }}"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
            <?php endif ?>
        </div>
    </nav>
    <button class="menu-toggle" onclick="toggleMenu()"><i class="bi bi-list"></i></button>
    <div class="backdrop" id="backdrop" onclick="toggleMenu()"></div>
    <style>
        .menu-category {
            padding: 10px 15px;
            margin-top: 15px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #3e8d9f;
        }
    </style>
    <nav class="sidebar" id="sidebar" style="padding-top:0;">
        <h4 class="mb-3">
            <a style="margin-right:0;margin-right: 0;
            white-space: pre-wrap;
            text-align: center;
            border-bottom: none;
            background: #56b0c5 !important;
            padding-top:10px;
            padding-bottom: 0px;" class="navbar-brand d-flex align-items-center flex-column" href="{{ url('/') }}">
                  <img src="/uploads/{{ $settings->web_icon }}" style="max-height: 84px;">
                  <div style="font-size:12px;text-transform: uppercase;font-weight: bold;"><?= $settings->web_title ?></div>
              </a>
        </h4>
        <?php if(isset($user)): ?>
        
        <!-- Admin Menu -->
        <?php if($user->role === 'admin'): ?>
        <div class="menu-category">Administrator</div>
        <a href="{{ url('/admin/') }}"><i class="bi bi-house-door"></i> Dashboard</a>
        
        <div class="menu-category">Manajemen Data</div>
        <a href="{{ url('/admin/users') }}"><i class="bi bi-people"></i> Master Akun</a>
        <a href="{{ url('/admin/layanan') }}"><i class="bi bi-tools"></i> Master Layanan</a>
        <a href="{{ url('/admin/registrasi') }}"><i class="bi bi-clock"></i> Data Registrasi</a>
        <a href="{{ url('/admin/tagihan') }}"><i class="bi bi-credit-card"></i> Data Tagihan</a>
        
        <div class="menu-category">Pengaturan</div>
        <a href="{{ url('/admin/settings') }}"><i class="bi bi-gear"></i> Pengaturan Web</a>
        <a href="{{ url('/profile') }}"><i class="bi bi-person"></i> Profil Akun</a>
        
        <!-- Peserta Menu -->
        <?php elseif($user->role === 'peserta'): ?>
        <div class="menu-category">Menu Utama</div>
        <a href="{{ url('/peserta/') }}"><i class="bi bi-house-door"></i> Dashboard</a>
        
        <div class="menu-category">Layanan</div>
        <a href="{{ url('/peserta/layanan') }}"><i class="bi bi-tools"></i> Layanan</a>
        <a href="{{ url('/peserta/langganan') }}"><i class="bi bi-person-vcard"></i> Langganan</a>
        <a href="{{ url('/peserta/tagihan') }}"><i class="bi bi-credit-card"></i> Tagihan</a>
        
        <div class="menu-category">Akun</div>
        <a href="{{ url('/profile') }}"><i class="bi bi-person"></i> Profil Akun</a>
        <?php endif ?>
        
        <div class="menu-category">Sistem</div>
        <a href="{{ url('/logout') }}"><i class="bi bi-box-arrow-right"></i> Logout</a>
        <?php endif ?>
    </nav>
    <div class="content">
        <div class="container my-5" style="margin-top: 70px !important;">
            <?php include $content ?>
        </div>
    </div>

    <script>
        function toggleMenu() {
            let sidebar = document.getElementById("sidebar");
            let backdrop = document.getElementById("backdrop");
            if (sidebar.style.width === "250px") {
                sidebar.style.width = "0";
                backdrop.style.display = "none";
            } else {
                sidebar.style.width = "250px";
                backdrop.style.display = "block";
            }
        }

        function handleResize() {
            let sidebar = document.getElementById("sidebar");
            let backdrop = document.getElementById("backdrop");
            if (window.innerWidth > 991.98) {
                sidebar.style.width = "250px";
                backdrop.style.display = "none";
            } else {
                sidebar.style.width = "0";
            }
        }

        window.addEventListener("resize", handleResize);
        handleResize();
    </script>
    <!-- Bootstrap JS dan Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script type="text/javascript">
        // working on button style
        document.querySelectorAll('.btn').forEach((item)=>{
            if(!item.classList.contains('btn-sm')){
                item.classList.add('btn-sm');
            }
        })

        document.querySelectorAll('div.card.card-primary.card-outline').forEach((item)=>{
            item.style.borderTopColor = '#56b0c5';
        })

        document.querySelectorAll('td').forEach((item)=>{
            if(item.innerText === 'active'){
                item.innerHTML = `
                    <span class="active">Aktif</span>
                `;
            }else if(item.innerText === 'nonactive'){
                item.innerHTML = `
                    <span class="nonactive">Tidak Aktif</span>
                `;
            }

            if(item.innerText === 'daily'){
                item.innerText = 'Perhari';
            }else if(item.innerText === 'weekly'){
                item.innerText = 'Perminggu';
            }else if(item.innerText === 'monthly'){
                item.innerText = 'Perbulan';
            }else if(item.innerText === 'yearly'){
                item.innerText = 'Pertahun';
            }

            if(item.innerText === 'pending'){
                item.innerHTML = `
                    <span class="pending">Pending</span>
                `;
            }else if(item.innerText === 'success'){
                item.innerHTML = `
                    <span class="active">Sukses</span>
                `;
            }else if(item.innerText === 'canceled'){
                item.innerHTML = `
                    <span class="nonactive">Gagal</span>
                `;
            }
        })
    </script>

</body>
</html>