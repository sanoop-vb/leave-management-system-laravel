<?php

namespace App\DataTables;

use App\Models\Leave;
use App\Services\LeaveService;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class RequestedLeavesDataTable extends DataTable
{
    public function __construct(private LeaveService $leaveService)
    {
        $this->leaveService = $leaveService;
    }

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Leave> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($query) {
                return view('actions.leaves.update', ['leave' => $query]);
            })
            ->setRowId('id');
            
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Leave>
     */
    public function query(Leave $model): QueryBuilder
    {
        $leaves = $model->with('user')->select('leaves.*')->newQuery()->where('approval_status', 'pending');

        if (request()->filled('type_of_leave')) {
            $leaves->where('type_of_leave', request('type_of_leave'));
        }

        if (request()->filled('start_date') && request()->filled('end_date')) {
            $leaves->whereBetween('from_date', [request('start_date'), request('end_date')]);
        }
        if (request()->filled('start_date')) {
            $leaves->whereDate('from_date', '>=', request('start_date'));
        }

        if (request()->filled('end_date')) {
            $leaves->whereDate('to_date', '<=', request('end_date'));
        }

        return $leaves;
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
                'url' => route('leaves.index'),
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
        return 'RequestedLeaves_' . date('YmdHis');
    }
}
