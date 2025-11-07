<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Image</th>
        </tr>

        @foreach ($data as $img)
            <tr>
                <td>{{$img->id}}</td>
                <td>{{$img->title}}</td>
                <td>
                    <img src="{{asset($img->image_path)}}" height="130" width="130" alt="Image">
                </td>
            </tr>
        @endforeach
    </table>
</body>
</html>
