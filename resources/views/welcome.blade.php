<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8">
    <title>simple</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  </head>
  <body class="bg-dark">
    <div class="d-flex flex-column vh-100">
      <nav class="d-flex justify-content-center py-2">
        <a href="{{route('login')}}" class="m-2 btn btn-outline-light" role="button">Логин</a>
        <a href="{{route('register')}}" class="m-2 btn btn-outline-light" role="button">Регистрация</a>
      </nav>

      <main class="d-flex flex-column flex-grow-1 justify-content-center">
        <section class="container d-flex flex-column align-items-center text-center">
          <header>
            <h1 class="text-light"><b>simple</b></h1>
          </header>
          <article class="text-light text-wrap col-md-6">
            <p>Индивидуальный проект с минималистичным дизайном и минимальным функционалом на веб-фреймворке Laravel.</p>
          </article>
        </section>
      </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>
