<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-book-half"></i>
            Librería Online
        </a>

        <button class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
<a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-house"></i>
                        Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['libros.php', 'detalle_libro.php']) ? 'active' : '' ?>" href="libros.php">
    <i class="bi bi-book"></i>
    Libros
</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['autores.php', 'detalle_autor.php']) ? 'active' : '' ?>" href="autores.php">
    <i class="bi bi-people"></i>
    Autores
</a>
                </li>
                

                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'contacto.php' ? 'active' : '' ?>" href="contacto.php">
                        <i class="bi bi-envelope"></i>
                        Contacto
                    </a>
                </li>

                <li class="nav-item">

    <a class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['comentarios.php']) ? 'active' : '' ?>"
       href="comentarios.php">

        <i class="bi bi-chat-left-text"></i>

        Comentarios

    </a>

</li>

            </ul>

        </div>

    </div>

</nav>