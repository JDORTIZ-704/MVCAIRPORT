<div class="sufee-login d-flex align-content-center flex-wrap">
        <div class="container">
            <div class="login-content">
                <div class="login-logo">
                    <a href="index.html">
                        <img class="align-content" src="vistas/img/plantilla/logo.jpg" alt="">
                    </a>
                </div>
                <div class="login-form">
                    <form method="post">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-flat m-b-30 m-t-30">Ingresar</button>
                        <?php
                        ControladorUsuarios::ctrLogin();
                        ?>

                    </form>

                    <hr>
                    <h6>¿No tienes cuenta? Regístrate</h6>
                    <form method="post">
                        <div class="form-group">
                            <input type="text" class="form-control" name="reg_nombre" placeholder="Nombre" required>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" name="reg_email" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" name="reg_password" placeholder="Clave (mín. 6)" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Registrarme</button>
                        <?php ControladorUsuarios::ctrRegistrar(); ?>
                    </form>


                </div>
            </div>
        </div>
    </div>
