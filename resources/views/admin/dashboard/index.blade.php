@extends('admin.layouts.app')
@section('content')
        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i>  Dashboard </h1>
              </div>
              <ul class="app-breadcrumb breadcrumb">
                <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
              </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="tile">
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card shadow-sm p-3">
                                    <h6>Total Users</h6>
                                    <h3>{{ $totalUsers }}</h3>
                                </div>
                            </div>
                        
                            <div class="col-md-3">
                                <div class="card shadow-sm p-3">
                                    <h6>Active</h6>
                                    <h3 class="text-success">{{ $activeUsers }}</h3>
                                </div>
                            </div>
                        
                            <div class="col-md-3">
                                <div class="card shadow-sm p-3">
                                    <h6>On Hold</h6>
                                    <h3 class="text-warning">{{ $holdUsers }}</h3>
                                </div>
                            </div>
                        
                            <div class="col-md-3">
                                <div class="card shadow-sm p-3">
                                    <h6>Waiting</h6>
                                    <h3 class="text-danger">{{ $waitingUsers }}</h3>
                                </div>
                            </div>
                        </div>
     <div class="row mt-4">
                        <div class="col-md-8">
                            <canvas id="usersChart"></canvas>
                        </div>
                    
                        <div class="col-md-4">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
<div class="card mt-4 p-3">
    <h5>Pending Users</h5>

    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendingUsers as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <a href="#" class="btn btn-success btn-sm">Approve</a>
                        <a href="#" class="btn btn-danger btn-sm">Reject</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
                    </div>

               
                                      </div>

            </div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const usersChart = new Chart(document.getElementById('usersChart'), {
    type: 'line',
    data: {
        labels: @json($dates),
        datasets: [{
            label: 'Users Growth',
            data: @json($counts),
            borderWidth: 2,
            tension: 0.3
        }]
    }
});

const statusChart = new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: ['Active', 'Hold', 'Waiting'],
        datasets: [{
            data: @json($statusCounts)
        }]
    }
});
</script>
          </main>
    @endsection
