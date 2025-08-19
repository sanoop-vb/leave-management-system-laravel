<form action="{{ route('leave.update', $leave->id) }}" method="POST">
    @csrf
    <button style="margin-left:10px;" class="btn btn-danger  float-right " type="submit" name="status"
        value="rejected">Decline</button>
    <button class="btn btn-primary float-right" type="submit" name="status"
        value="approved">Accept</button>
</form>