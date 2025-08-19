<body class="bg-red-100">
    <div class="container">
        <div class="space-y-4 mb-6">
            <p>Hi {{ $leave->user->name }} </p>
            <h2 class="text-4xl fw-800">Your leave application got rejected</h3>
                <p>Unfortunately your leave application is not approved</p>
                <a class="btn btn-red-500 rounded-full px-6 w-full w-lg-48" href="#">Try to apply again</a>
        </div>
        <div class="card rounded-3xl px-4 py-8 p-lg-10 mb-6">
            <h3 class="text-center">Receipt from Leave Manager</h3>
            <div class="card text-white bg-dark mb-3">
                <div class="card-header bg-dark ">
                    <strong>Leave requested for:{{ $leave->date_of_leave }} | Name:{{ $leave->user->name }}</strong>
                    <i class="float-right" style="font-size:85%;">Request sent on :- {{ $leave->date_of_request }}</i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $leave->type_of_leave }}</h5>
                    <p class="card-text">{{ $leave->description }}</p>
                    <p class=" float-right btn btn-outline-danger"><b>Status</b>: rejected</p>
                </div>
            </div>
            <hr class="my-6">
            <p>If you have any questions, contact us at <a href="#">leavemanager@gmail.com</a>.</p>
        </div>
    </div>
</body>