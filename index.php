<!Doctype html>
<html lang="pt-br">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <title>BuscaDou</title>
</head>

<body>

    <div class="container">

        <div class="row">

            <div class="col-lg-12 mt-5 mb-5">
                <h2 class="text-center">Pesquisa</h2>
            </div>

            <div class="col-lg-12">
                <form name="search" method="POST" action="controladores/search.php">
                    <div class="form-group">
                        <input type="text" class="form-control" id="termo" name="termo" placeholder="Digite o nome do servidor" />
                        <button type="submit" class="btn btn-primary btn-sm btn-block">Buscar</button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="js/jquery-3.5.1.slim.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>