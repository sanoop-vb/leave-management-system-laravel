<?php

namespace App\DataTables;

use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UpdatedLeaveDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Leave> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

            ->setRowClass(function ($query) {
                return $query->approval_status === 'approved' ? 'alert-success' : 'alert-danger';
            })
            ->addIndexColumn()
            ->editColumn('from_date', function ($row) {
                return Carbon::parse($row->from_date)->format('d-m-Y');
            })
            ->editColumn('to_date', function ($row) {
                return Carbon::parse($row->to_date)->format('d-m-Y');
            })
            ->editColumn('date_of_request', function ($row) {
                return Carbon::parse($row->date_of_request)->format('d-m-Y');
            });
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Leave>
     */
    public function query(Leave $model): QueryBuilder
    {
        $usersLeaves = $model->with('user')->select('leaves.*')->newQuery()->whereIn('approval_status', ['approved', 'rejected']);

        if (request()->filled('type_of_leave')) {
            $usersLeaves->where('type_of_leave', request('type_of_leave'));
        }

        if (request()->filled('approval_status')) {
            $usersLeaves->where('approval_status', request('approval_status'));
        }

        if (request()->filled('start_date') && request()->filled('end_date')) {
            $usersLeaves->whereBetween('from_date', [request('start_date'), request('end_date')]);
        }
        if (request()->filled('start_date')) {
            $usersLeaves->whereDate('from_date', '>=', request('start_date'));
        }

        if (request()->filled('end_date')) {
            $usersLeaves->whereDate('to_date', '<=', request('end_date'));
        }

        return $usersLeaves;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('dataTableBuilder')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->ajax([
                'url' => route('users.leaves'),
                'data' => 'function(d) {
                        d.type_of_leave = $("#leaveTypeFilter").val();
                        d.approval_status = $("#statusFilter").val();
                        d.start_date = $("#startDateFilter").val();
                        d.end_date = $("#endDateFilter").val();
                    }',
            ])
            ->parameters([
                'initComplete' => 'function() {
                let api = this.api();
                $("#leaveTypeFilter, #statusFilter, #startDateFilter,#endDateFilter").on("change", function() {
                    api.ajax.reload();
                })
                    }',
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
            ->title('Sl.No')
            ->searchable(false)
            ->orderable(false),
            Column::make('user.name'),
            Column::make('type_of_leave'),
            Column::make('description'),
            Column::make('from_date'),
            Column::make('to_date'),
            Column::make('approval_status'),
            Column::make('date_of_request'),

        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Leave_' . date('YmdHis');
    }
}
