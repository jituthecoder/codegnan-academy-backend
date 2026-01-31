@extends('admin.layouts.app')

@section('title', 'Tests — Admin')

@section('content')
  <div class="admin-header">
    <div>
      <h2 style="margin:0;font-size:20px">Tests</h2>
      <div class="muted">Manage tests and attempts</div>
    </div>

    <div>
      <a class="btn" href="{{ route('admin.tests.create') }}">Create test</a>
    </div>
  </div>

  <div class="card table-wrapper">
    @if($tests->isEmpty())
      <div style="padding:36px;text-align:center;color:#64748b">No tests yet — <a href="{{ route('admin.tests.create') }}">create one</a>.</div>
    @else
      <table class="admin-table" role="table">
        <thead>
          <tr>
            <th>Title</th>
            <th>Marks</th>
            <th>Minutes</th>
            <th>Questions</th>
            <th style="width:160px">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($tests as $t)
            <tr>
              <td>
                <div style="font-weight:600">{{ $t->title }}</div>
                <div class="muted">#{{ $t->test_number }}</div>
              </td>
              <td>{{ $t->marks }}</td>
              <td>{{ $t->minutes }}</td>
              <td>{{ $t->questions_count }}</td>
              <td>
                <a class="link" href="{{ route('admin.tests.edit', $t) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('admin.tests.destroy', $t) }}" style="display:inline">
                  @csrf @method('DELETE')
                  <button class="link" onclick="return confirm('Delete this test?')">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div style="margin-top:14px">{{ $tests->links() }}</div>
    @endif
  </div>
@endsection