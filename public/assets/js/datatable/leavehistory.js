$(document).ready(function() {
    $('#downloadLeaves').on('click', function() {
        let type_of_leave = $('#leaveTypeFilter').val();
        let approval_status = $('#statusFilter').val();
        let start_date = $('#startDateFilter').val();
        let end_date = $('#endDateFilter').val();
        
        // Append filter parameters to the URL for downloading
        window.location.href = downloadUrl + "?type_of_leave=" + type_of_leave + "&approval_status=" + approval_status + "&start_date=" + start_date +
            "&end_date=" + end_date;
    });
});