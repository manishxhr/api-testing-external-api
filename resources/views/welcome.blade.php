<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" >
  </head>
  <body>
    <div class="container">
        <h1>test free api's</h1>
    </div>

    <div>

        <table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">First</th>
      <th scope="col">Last</th>
      <th scope="col">Handle</th>
      <th scope="col">email</th>

    </tr>
  </thead>
  <tbody>
    @foreach ($posts as $post )
        
 
    <tr>
      {{-- <th scope="row">1</th> --}}
      <td>{{ $post['id'] }}</td>
      <td>{{ $post['name'] }}</td>
      <td>{{ $post['username']  }}</td>
      <td>{{ $post['email']  }}</td>
      <td>{{ $post['website'] }}</td>
    </tr>
       @endforeach
   
  </tbody>
</table>
        
    </div>
    
  </body>
</html>