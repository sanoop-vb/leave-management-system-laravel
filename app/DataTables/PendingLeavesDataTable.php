<?php

namespace App\DataTables;

use App\Models\Leave;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PendingLeavesDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Leave> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($query) {
                return view('actions.leaves.cancel', ['leave' => $query]);
            })
            ->setRowId('id')
            ->setRowClass(function ($query) {
                return $query->approval_status === 'approved' ? 'alert-success' : 'alert-danger';
            });
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<PendingLeafe>
     */
    public function query(Leave $model): QueryBuilder
    {
        $pendingLeaves = $model->newQuery()->where([
            ['user_id', Auth::user()->id],
            ['approval_status', 'pending'],
        ]);

        if (request()->filled('type_of_leave')) {
            $pendingLeaves->where('type_of_leave', request('type_of_leave'));
        }

        if (request()->filled('start_date') && request()->filled('end_date')) {
            $pendingLeaves->whereBetween('from_date', [request('start_date'), request('end_date')]);
        }
        if (request()->filled('start_date')) {
            $pendingLeaves->whereDate('from_date', '>=', request('start_date'));
        }

        if (request()->filled('end_date')) {
            $pendingLeaves->whereDate('to_date', '<=', request('end_date'));
        }

        return $pendingLeaves;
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
            ->addAction()
            ->selectStyleSingle()
            ->ajax([
                'url' => route('leave.pending'),
                'data' => 'function(d) {
                        d.type_of_leave = $("#leaveTypeFilter").val();
                        d.start_date = $("#startDateFilter").val();
                        d.end_date = $("#endDateFilter").val();
                    }',
            ])
            ->parameters([
                'initComplete' => 'function() {
                let api = this.api();
                $("#leaveTypeFilter,#startDateFilter,#endDateFilter").on("change", function() {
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
            Column::make('id'),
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
        return 'PendingLeaves_' . date('YmdHis');
    }
}
