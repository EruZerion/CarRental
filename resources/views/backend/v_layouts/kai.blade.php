<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <title>R-car</title>
        <meta
            content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
            name="viewport"
        />
        <link
            rel="icon"
            href="{{ asset('image/logo.png') }}"
            type="image/x-icon"
        />
        <link href="{{ asset('backend/assets/css/kaiadmin.min.css') }}" />


        {{-- start css & java matrik --}}
        <!-- Custom CSS -->
        <link rel="stylesheet" type="text/css" href="{{ asset('backend/extra-libs/multicheck/multicheck.css') }}">
        <link href="{{ asset('backend/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}" rel="stylesheet">
        <link href="{{ asset('backend/dist/css/style.min.css') }}" rel="stylesheet">
        <!-- Load jQuery -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <!-- Load SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Fonts and icons -->
        <script src="{{ asset('backend/assets/js/plugin/webfont/webfont.min.js') }}"></script>
        <script>
            WebFont.load({
                google: { families: ["Public Sans:300,400,500,600,700"] },
                custom: {
                    families: [
                        "Font Awesome 5 Solid",
                        "Font Awesome 5 Regular",
                        "Font Awesome 5 Brands",
                        "simple-line-icons",
                    ],
                    urls: ["asset('backend/assets/css/fonts.min.css')"],
                },
                active: function () {
                    sessionStorage.fonts = true;
                },
            });
        </script>

        <!-- CSS Files -->
        <link
            rel="stylesheet"
            href="{{ asset('backend/assets/css/bootstrap.min.css') }}"
        />
        <link
            rel="stylesheet"
            href="{{ asset('backend/assets/css/plugins.min.css') }}"
        />
        <link
            rel="stylesheet"
            href="{{ asset('backend/assets/css/kaiadmin.min.css') }}"
        />

        <!-- CSS Just for demo purpose, don't include it in your project -->
        <link
            rel="stylesheet"
            href="{{ asset('backend/assets/css/demo.css') }}"
        />
    </head>
    <body>
        <div class="wrapper">
         <!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
      <!-- Logo Header -->
      <div class="logo-header" data-background-color="dark">
        <a href="/beranda" class="logo">
          <img src="{{ asset('backend/assets/img/kaiadmin/remove1.png') }}" alt="navbar brand" class="navbar-brand" height="20" />
        </a>
        <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
      <div class="sidebar-content">
        <ul class="nav nav-secondary">
          <!-- Beranda -->
          <li class="nav-item">
            <a href="{{ route('backend.beranda') }}">
              <i class="fas fa-home"></i>
              <p>Beranda</p>
            </a>
          </li>
  
          <!-- User -->
          <li class="nav-item">
            <a href="{{ route('backend.user.index') }}">
              <i class="fas fa-user"></i>
              <p>User</p>
            </a>
          </li>
          <!-- Customer -->
          <li class="nav-item">
            <a href="{{ route('backend.customer.index') }}">
              <i class="mdi mdi-account-multiple"></i>
              <p>Customer</p>
            </a>
          </li>
  
          <!-- Merk -->
          <li class="nav-item">
            <a href="{{ route('backend.merk.index') }}">
              <i class="fas fa-tags"></i>
              <p>Merk</p>
            </a>
          </li>
  
          <!-- Jenis Mobil -->
          <li class="nav-item">
            <a href="{{ route('backend.mobil.index') }}">
              <i class="fas fa-car"></i>
              <p>Jenis Mobil</p>
            </a>
          </li>
  
          <!-- Penyewaan -->
          <li class="nav-item">
            <a href="{{ route('backend.penyewa.index') }}">
              <i class="fas fa-file-alt"></i>
              <p>Penyewa</p>
            </a>
          </li>
  
          <!-- Data Transaksi -->
        <li class="nav-item">
            <a data-bs-toggle="collapse" href="#dataTransaksi" aria-expanded="false">
              <i class="fas fa-exchange-alt"></i>
              <p>Data Transaksi</p>
              <span class="caret"></span>
            </a>
            <div class="collapse" id="dataTransaksi">
              <ul class="nav nav-collapse">
                <li>
                  <a href="{{ route('backend.penyewaan.index') }}">
                    <i class="fas fa-file-alt"></i>
                    <span>Penyewaan</span>
                  </a>
                </li>
                <li>
                  <a data-bs-toggle="collapse" href="#dataLaporan" aria-expanded="false">
                    <i class="fas fa-file-chart"></i>
                    <span>Data Laporan</span>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="dataLaporan">
                    <ul class="nav nav-collapse subnav">
                      <li>
                        <a href="{{ route('backend.laporan.formuser') }}">
                          <i class="fas fa-user"></i>
                          <span>Laporan User</span>
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('backend.laporan.formmerk') }}">
                          <i class="fas fa-tags"></i>
                          <span>Laporan Merk</span>
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('backend.laporan.formmobil') }}">
                          <i class="fas fa-car"></i>
                          <span>Laporan Jenis Mobil</span>
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('backend.laporan.formpenyewa') }}" >
                          <i class="fas fa-users"></i>
                          <span>Laporan Penyewa</span>
                        </a>
                      </li>
                      <li>
                        <a href="{{ route('backend.laporan.formpenyewaan') }}">
                          <i class="fas fa-file-alt"></i>
                          <span>Laporan Penyewaan</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>
              </ul>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <!-- End Sidebar -->
  
  
            <div class="main-panel">
                <div class="main-header">
                    <div class="main-header-logo">
                        <!-- Logo Header -->
                        <div class="logo-header" data-background-color="dark">
                            <a href="../index.html" class="logo">
                                <img
                                    src="../assets/img/kaiadmin/logo_light.svg"
                                    alt="navbar brand"
                                    class="navbar-brand"
                                    height="20"
                                />
                            </a>
                            <div class="nav-toggle">
                                <button class="btn btn-toggle toggle-sidebar">
                                    <i class="gg-menu-right"></i>
                                </button>
                                <button class="btn btn-toggle sidenav-toggler">
                                    <i class="gg-menu-left"></i>
                                </button>
                            </div>
                            <button class="topbar-toggler more">
                                <i class="gg-more-vertical-alt"></i>
                            </button>
                        </div>
                        <!-- End Logo Header -->
                    </div>
                        <!-- Navbar Header -->
          <nav
          class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
        >
          <div class="container-fluid">
            <nav
              class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex"
            >
            </nav>

            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
              <li
                class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none"
              >
                <a
                  class="nav-link dropdown-toggle"
                  data-bs-toggle="dropdown"
                  href="#"
                  role="button"
                  aria-expanded="false"
                  aria-haspopup="true"
                >
                  <i class="fa fa-search"></i>
                </a>
              

              <li class="nav-item topbar-user dropdown hidden-caret">
                <a
                  class="dropdown-toggle profile-pic"
                  data-bs-toggle="dropdown"
                  href="#"
                  aria-expanded="false"
                >
                  <div class="avatar-sm">
                    @if (Auth::user()->foto)
                    <img src="{{ asset('storage/img-user/' . Auth::user()->foto) }}" alt="user" class="rounded-circle" width="31">
                    @else
                    <img src="{{ asset('storage/img-user/img-default.jpg') }}" alt="user" class="rounded-circle" width="31">
                    @endif
                  </div>
                  <span class="profile-username">
                    <span class="op-7">Hi,</span>
                    <span class="fw-bold">{{ Auth::user()->nama}}</span>
                  </span>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                  <div class="dropdown-user-scroll scrollbar-outer">
                    <li>
                      <div class="user-box">
                        <div class="avatar-lg">
                          @if (Auth::user()->foto)
                          <img src="{{ asset('storage/img-user/' . Auth::user()->foto) }}" alt="user" class="rounded-circle" width="31">
                          @else
                          <img src="{{ asset('storage/img-user/img-default.jpg') }}" alt="user" class="rounded-circle" width="31">
                          @endif
                        </div>
                        <div class="u-text">
                          <h4>{{ Auth::user()->nama}}</h4>
                          <p class="text-muted">{{ Auth::user()->email}}</p>
                          <a
                            href="{{ route('backend.user.edit', ['user' => Auth::user()->id]) }}"
                            class="btn btn-xs btn-secondary btn-sm"
                            >View Profile</a
                          >
                        </div>
                      </div>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><i class="fa fa-power-off m-r-5 m-l-5"></i> Keluar</a>
                    </li>
                  </div>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>

            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <!-- /@yielAwal  -->
                @yield('content')
                 <!-- /@yielAkhir  -->
               
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Right sidebar -->
                <!-- ============================================================== -->
                <!-- .right-sidebar -->
                <!-- ============================================================== -->
                <!-- End Right sidebar -->
                <!-- ============================================================== -->
            </div>


            <footer class="footer">
                <div class="container-fluid d-flex justify-content-between">
                    <nav class="pull-left">
                        
                    </nav>
                    <div class="copyright">
                        2024, made with
                        <i class="fa fa-heart heart text-danger"></i> by
                        <a href="http://www.themekita.com">ThemeKita</a>
                    </div>
                   
                </div>
            </footer>
        </div>

         
    </div>
    <!--   Core JS Files   -->
    <script src="{{ asset('backend/assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/core/bootstrap.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $("#basic-datatables").DataTable({});

            $("#multi-filter-select").DataTable({
                pageLength: 5,
                initComplete: function () {
                    this.api()
                        .columns()
                        .every(function () {
                            var column = this;
                            var select = $(
                                '<select class="form-select"><option value=""></option></select>'
                            )
                                .appendTo($(column.footer()).empty())
                                .on("change", function () {
                                    var val =
                                        $.fn.dataTable.util.escapeRegex(
                                            $(this).val()
                                        );

                                    column
                                        .search(
                                            val ? "^" + val + "$" : "",
                                            true,
                                            false
                                        )
                                        .draw();
                                });

                            column
                                .data()
                                .unique()
                                .sort()
                                .each(function (d, j) {
                                    select.append(
                                        '<option value="' +
                                            d +
                                            '">' +
                                            d +
                                            "</option>"
                                    );
                                });
                        });
                },
            });

            // Add Row
            $("#add-row").DataTable({
                pageLength: 5,
            });

            var action =
                '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

            $("#addRowButton").click(function () {
                $("#add-row")
                    .dataTable()
                    .fnAddData([
                        $("#addName").val(),
                        $("#addPosition").val(),
                        $("#addOffice").val(),
                        action,
                    ]);
                $("#addRowModal").modal("hide");
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
          KaiAdmin.initSidebar();
        });
      </script>
      


    {{-- punyanya matrik --}}
     <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="{{ asset('backend/libs/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="{{ asset('backend/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('backend/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="{{ asset('backend/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/sparkline/sparkline.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('backend/dist/js/waves.js') }}"></script>
    <!--Menu sidebar -->
    <script src="{{ asset('backend/dist/js/sidebarmenu.js') }}"></script>
    <!--Custom JavaScript -->
    <script src="{{ asset('backend/dist/js/custom.min.js') }}"></script>
    <!-- this page js -->
    <script src="{{ asset('backend/extra-libs/multicheck/datatable-checkbox-init.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/multicheck/jquery.multicheck.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/DataTables/datatables.min.js') }}"></script>
    <script>
        /****************************************
         *       Basic Table                   *
         ****************************************/
        $('#zero_config').DataTable();
    </script>
    <!-- form keluar app -->
    <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="d-none">
    @csrf
    </form>
    <!-- form keluar app end -->
    <!-- sweetalert -->
    <script src="{{ asset('sweetalert/sweetalert2.all.min') }}"></script>
    <!-- sweetalert End -->
    <!-- konfirmasi success-->
    @if (session('success'))
    <script>
        Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: "{{ session('success') }}"
    });
    </script>
    @endif
    <!-- konfirmasi success End-->

    <script type="text/javascript">
        //Konfirmasi delete
        $('.show_confirm').click(function(event) {
        var form = $(this).closest("form");
        var konfdelete = $(this).data("konf-delete");
        event.preventDefault();
        Swal.fire({
            title: 'Konfirmasi Hapus Data?',
            html: "Data yang dihapus <strong>" + konfdelete + "</strong> tidak dapat dikembalikan!",
        
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, dihapus',
            cancelButtonText: 'Batal'
            }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success')
                    .then(() => {
                        form.submit();
                    });
                }
            });
         });
    </script>

    {{-- previewfoto --}}
    <script>
        function previewFoto(){
            const foto = document.querySelector('input[name="foto"]');
            const fotoPreview = document.querySelector('.foto-preview');
            fotoPreview.style.display = 'block';
            const fotoReader = new FileReader();
            fotoReader.readAsDataURL(foto.files[0]);
            fotoReader.onload = function(fotoEvent){
                fotoPreview.src = fotoEvent.target.result;
                fotoPreview.style.width = '100%';
            }
        }
    </script>

    {{-- ckeditor.js --}}
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script> 

    <script>
        ClassicEditor
            .create(document.querySelector('#ckeditor')) // pastikan id #ckeditor ada di HTML
            .catch(error => {
                console.error(error);
            });
    </script>
    {{-- end matrik --}}

    @yield('scripts')
</body>
</html>

