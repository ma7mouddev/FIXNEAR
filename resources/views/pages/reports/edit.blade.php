@extends('layouts.app')

@section('title', __('fixnear.reports.edit_title', ['id' => $report->id]))

@section('content')
<livewire:report-form :report-id="$report->id" />
@endsection
