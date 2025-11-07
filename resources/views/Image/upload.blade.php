<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{url('uploads')}}" method="post" enctype="multipart/form-data">

        @csrf

        <label >Title : </label>
        <input type="text" name="title" required> <br>

        @error('title')
            <span style="color:red;">{{$message}}</span>
        @enderror

        <br><br>

        <label >Upload Image : </label>
        <input type="file" name="Upload" required><br>

        @error('Upload')
            <span style="color:red;">{{$message}}</span>
        @enderror

        <br><br>

        <input type="submit" value="Upload">
    </form>

    {{-- @if (session('success'))
        <h5>{{session('success')}}</h5> --}}

        {{-- the image i uploaded will be displayed --}}
        {{-- <img src="{{session('success')}}"  height="130" width="130" alt=""> --}}
    {{-- @endif --}}

</body>
</html>
