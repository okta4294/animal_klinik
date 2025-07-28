<!doctype html>
<html lang="id">

<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Halaman Login</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light" style="background-color: #f1f1f1;">
   <div class="container min-vh-100 d-flex justify-content-center align-items-center">
      <div class="row w-75 justify-content-center">
         <div class="col-md-5">
            <div class="card shadow rounded p-4" style="background-color: #fff; border: 1px solid #ddd;">
               <div class="card-body">
                  <h4 class="text-center mb-4">Login</h4>

                  <?php if (session()->getFlashdata('errors')): ?>
                     <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('errors') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     </div>
                  <?php endif; ?>

                  <form action="<?= base_url('login') ?>" method="post">
                     <?= csrf_field(); ?>

                     <div class="form-floating mb-3">
                        <input type="text"
                           class="form-control <?= isset($pesan) && $pesan->hasError('username') ? 'is-invalid' : '' ?>"
                           id="username"
                           name="username"
                           placeholder="Username"
                           value="<?= old('username') ?>">
                        <label for="username">Username</label>
                        <?php if (isset($pesan) && $pesan->hasError('username')): ?>
                           <div class="invalid-feedback">
                              <?= $pesan->getError('username'); ?>
                           </div>
                        <?php endif; ?>
                     </div>

                     <div class="form-floating mb-3">
                        <input type="password"
                           class="form-control <?= isset($pesan) && $pesan->hasError('password') ? 'is-invalid' : '' ?>"
                           id="password"
                           name="password"
                           placeholder="Password">
                        <label for="password">Password</label>
                        <?php if (isset($pesan) && $pesan->hasError('password')): ?>
                           <div class="invalid-feedback">
                              <?= $pesan->getError('password'); ?>
                           </div>
                        <?php endif; ?>
                     </div>

                     <button type="submit" class="btn btn-primary w-100">Login</button>
                  </form>

               </div>
            </div>
         </div>
      </div>
   </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>


</html>