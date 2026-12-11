@include('student.Header')
<table border="1">

    <tr>
        <th>ID</th>
        <th>name</th>
        <th>Email</th>
        <th>Phone</th>

    </tr>


    <tr>
        <td>{{$student->id}}</td>
        <td> {{$student->name}}</td>
        <td>{{$student->email}}</td>
        <td>{{$student->phone}}</td>


    </tr>

</table>
@include('toast')
</body>

</html>