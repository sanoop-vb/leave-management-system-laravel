<form action="{{route('leaves.destroy',$leave->id)}}" method="POST">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger float-right confirmation" id="cancel" type="submit">Cancel
        Request</button>
</form>
<a href="{{ route('leaves.edit', $leave) }}"><button type="button"
    class="btn btn-outline-primary">edit</button></a>

<script>

        $('.confirmation').on('click', function() {
            return alert('Are you sure to cancel request?');
        });

</script>
