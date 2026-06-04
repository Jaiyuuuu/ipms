@extends('layouts.dashboard')

@section('title', 'Admin IPCR Records')

@section('content')
    <section class="section content-section active">
        <div class="dashboard-top">
            <h1>Admin IPCR Records</h1>
            <p>Manage all IPCR records across faculty, Program Head, and Dean approvals.</p>
        </div>

        <div style="margin-bottom: 20px; display: flex; align-items: center;">
            <span style="font-size: 18px; margin-right: 10px;">🔍</span>
            <input type="text" id="tableSearch" onkeyup="filterTable()" placeholder="Search records by faculty name, period, or status..." style="width: 100%; max-width: 400px; padding: 12px 15px; border: 1px solid #bdc3c7; border-radius: 6px; font-size: 14px; outline: none; transition: border-color 0.2s;">
        </div>

        <script>
            function filterTable() {
                const input = document.getElementById("tableSearch");
                const filter = input.value.toLowerCase();
                const table = document.querySelector("table");
                const tr = table.getElementsByTagName("tr");

                for (let i = 1; i < tr.length; i++) {
                    let row = tr[i];
                    let textContent = row.textContent || row.innerText;
                    
                    if (textContent.toLowerCase().indexOf(filter) > -1) {
                        row.style.display = ""; 
                    } else {
                        row.style.display = "none"; 
                    }
                }
            }
        </script>

        <table style="width:100%; border-collapse:collapse; margin-top:20px;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Faculty</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Period</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Status</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Final Rating</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Program Head</th>
                    <th style="text-align:left; padding:12px; border-bottom:1px solid #ddd;">Dean</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forms as $form)
                    <tr>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->faculty_name }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->period ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->status }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ $form->final_rating }}%</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ optional($form->programHeadReviewer)->name ?? 'N/A' }}</td>
                        <td style="padding:12px; border-bottom:1px solid #eee;">{{ optional($form->deanReviewer)->name ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:12px; text-align:center; color:#555;">No IPCR records available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
