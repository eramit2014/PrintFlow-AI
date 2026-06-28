@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container-fluid">

    <!-- Welcome -->
    <div class="mb-4">
        <h2 class="fw-bold">
            Welcome Back, Amit 👋
        </h2>

        <p class="text-muted">
            Enterprise Printing CRM Dashboard
        </p>
    </div>

    <!-- Stats -->
    <div class="row">

        <x-stat-card
            title="Total Leads"
            value="154"
            subtitle="+12% This Month"
            icon="bi bi-people-fill"/>

        <x-stat-card
            title="Orders"
            value="86"
            subtitle="Pending 12"
            icon="bi bi-box-fill"/>

        <x-stat-card
            title="Revenue"
            value="£24,560"
            subtitle="+18%"
            icon="bi bi-currency-pound"/>

        <x-stat-card
            title="Profit"
            value="32%"
            subtitle="Excellent"
            icon="bi bi-graph-up-arrow"/>

    </div>

    <!-- Revenue + Activity -->
    <div class="row mt-4">

        <div class="col-lg-8">

            <div class="card shadow-sm rounded-4">

                <div class="card-header fw-bold">
                    Revenue Overview
                </div>

                <div class="card-body">

                    <div id="chart"
                         style="height:300px;display:flex;align-items:center;justify-content:center;color:#999;">

                        Revenue Chart Coming Soon...

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card shadow-sm rounded-4">

                <div class="card-header fw-bold">

                    Recent Activities

                </div>

                <div class="card-body">

                    <ul class="list-group list-group-flush">

                        @foreach($activities as $activity)

                            <li class="list-group-item">

                                <i class="bi bi-check-circle-fill text-success me-2"></i>

                                {{ $activity }}

                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    </div>

    <!-- Recent Leads -->
    <div class="row mt-4">

        <div class="col-lg-12">

            <div class="card shadow-sm rounded-4">

                <div class="card-header fw-bold">

                    Recent Leads

                </div>

                <div class="card-body p-0">

                    <table class="table table-hover mb-0">

                        <thead>

                            <tr>

                                <th>Company</th>
                                <th>Country</th>
                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($recentLeads as $lead)

                                <tr>

                                    <td>{{ $lead['company'] }}</td>

                                    <td>{{ $lead['country'] }}</td>

                                    <td>

                                        <span class="badge bg-primary">

                                            {{ $lead['status'] }}

                                        </span>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection