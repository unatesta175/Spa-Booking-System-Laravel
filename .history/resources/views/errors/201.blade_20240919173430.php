<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kapas Spa Beauty | Pending Payment</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition">
  <div class="wrapper">
    <!-- Content Wrapper. Contains page content -->
    <div class="d-flex justify-content-center align-items-center" style="height: 100vh">
      <!-- Main content -->
      <section class="content">
        <div class="error-page p-3">
          <h2 class="headline text-warning">
            <img src="{{ asset('img/phone.png') }}" height="150px" alt="">
          </h2>

          <div class="error-content pt-3">
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Your card is unavailable!</h3>

            <p class="text-center text-md-left">
              We have received your order, but not your payment.
              Please make a payment first to view your digital wedding card :)
            </p>
          </div>
          <!-- /.error-content -->
        </div>
        <!-- /.error-page -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
  </div>

    <!-- Bootstrap 4 -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
