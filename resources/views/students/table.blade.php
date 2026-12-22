@section('content')
<div class="row px-2 mb-3" style="justify-content: space-between">
    <div class="d-flex justify-content-between align-items-center w-100">
        <div class="">
            <h4 class="font-weight-bold">List of Students</h4>
        </div>
        <div class="">
            <a class="btn btn-success" href="{{ route('students.create') }}">
                <i class="fas fa-plus mr-1"></i> Add New Student
            </a>
        </div>
    </div>
</div>


@if ($message = Session::get('success'))
<div class="alert alert-success">
    <p>{{ $message }}</p>
</div>
@endif

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Name</th>
        <th>Email</th>
        <th>Joined On</th>
        <th width="280px">Action</th>
    </tr>
    @foreach ($students as $s)
    <tr>
        <td>{{ $s->id }}</td>
        <td>{{ $s->name }}</td>
        <td>{{ $s->email }}</td>
        <td>{{ $s->created_at }}</td>
        <td>
            <form action="{{ route('students.destroy',$s->id) }}" method="POST">
                <a class="btn btn-outline-info btn-sm" href="{{ route('students.show',$s->id) }}">View</a>
                <a class="btn btn-outline-success btn-sm" href="{{ route('students.edit',$s->id) }}"><i class="fas fa-edit"></i></a>
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
