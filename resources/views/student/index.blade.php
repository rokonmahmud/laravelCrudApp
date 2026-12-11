@include('student.Header')
    <table border="1">
       
        <tr>
            <th>ID</th>
            <th>name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Action</th>
        </tr>
    
         @foreach ($students as $student)
        <tr>
            <td>{{$student->id}}</td>
            <td><a href="{{route('students.show', $student)}}">{{$student->name}}</a></td>
            <td>{{$student->email}}</td>
            <!-- <td>{{$student->phone}}</td> -->
            <td><a href="{{route('students.edit', $student)}}">EDIT</a> |
                
             <form action="{{route('students.destroy',$student)}}" method="post">
                @csrf
                @method("DELETE")
                <input type="submit" value="DELETE">
             </form>
            </td>
        </tr>
     @endforeach
    </table>
    @include('toast')
     <script>
        // @session("success")
        //     toastr.success("{{ $value }}", "Success");
        // @endsession
     </script>
</body>

</html>