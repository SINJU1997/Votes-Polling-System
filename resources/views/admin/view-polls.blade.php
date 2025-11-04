@extends('admin.layout')
@section('content')
<!-- Polls start -->

<div class="container-fluid pt-4 px-4 pb-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">All Polls</h6>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Question</th>
                                <th>Option 1</th>
                                <th>Option 2</th>
                                <th>Option 3</th>
                                <th>Option 4</th>
                                <th>Expire Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($polls as $poll)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $poll->question }}</td>
                                <td>{{ $poll->option1 }}</td>
                                <td>{{ $poll->option2 }}</td>
                                <td>{{ $poll->option3 ?? '-' }}</td>
                                <td>{{ $poll->option4 ?? '-' }}</td>
                                <td>{{ $poll->expire_date->format('d-m-Y') }}</td>
                                <td>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-warning"
                                        title="Download"
                                        data-bs-toggle="modal"
                                        data-bs-target="#downloadModal"
                                        onclick="document.getElementById('downloadModal').dataset.pollId='{{ $poll->id }}'">
                                        <i class="bi bi-download"></i>
                                    </a>

                                    <a href="javascript:void(0);"
                                        class="btn btn-sm btn-success"
                                        data-poll='@json($poll)'
                                        onclick="openStatusModal(this.dataset.poll)">Status</a>
                                    <button class="btn btn-sm btn-primary"
                                        data-poll='@json($poll)'
                                        onclick="openEditModal(this.dataset.poll)">
                                        Edit
                                    </button>
                                    <a href="javascript:void(0);"
                                        class="btn btn-sm btn-danger deleteBtn"
                                        data-href="/admin/poll/delete/{{ $poll->id }}">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">No polls found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $polls->onEachSide(1)->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Bootstrap Modal -->
<div class="modal fade" id="downloadModal" tabindex="-1" aria-labelledby="downloadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="downloadModalLabel">Choose Download Format</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <button class="btn btn-success me-2" onclick="downloadFile('excel', document.getElementById('downloadModal').dataset.pollId)">Excel</button>
                <button class="btn btn-primary" onclick="downloadFile('csv', document.getElementById('downloadModal').dataset.pollId)">CSV</button>
            </div>
        </div>
    </div>
</div>

<script>
    function downloadFile(format, pollId) {
        if (format === 'excel') {
            window.location.href = `/download/excel/${pollId}`;
        } else if (format === 'csv') {
            window.location.href = `/download/csv/${pollId}`;
        }

        // Close modal
        const modalEl = document.getElementById('downloadModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();
    }
</script>

<!-- Poll Status Modal -->
<div class="modal fade" id="pollStatusModal" tabindex="-1" aria-labelledby="pollStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pollStatusModalLabel">Poll Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 id="status_question" class="mb-3"></h5>
                <p><strong>Expire Date:</strong> <span id="status_expire_date"></span></p>
                <hr>

                <div id="status_options"></div>
                <p><strong>Total Votes:</strong> <span id="status_total_votes"></span></p>
                <canvas id="pollChart" style="max-height: 300px;"></canvas>

            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let pollChart;

    function formatDateDDMMYYYY(dateString) {
        const date = new Date(dateString);
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0'); // Months are 0-based
        const year = date.getFullYear(); // full 4-digit year
        return `${day}-${month}-${year}`;
    }

    function openStatusModal(pollData) {
        const poll = JSON.parse(pollData);

        document.getElementById('status_question').textContent = poll.question;
        document.getElementById('status_expire_date').textContent = formatDateDDMMYYYY(poll.expire_date);


        const optionsContainer = document.getElementById('status_options');
        optionsContainer.innerHTML = '';

        const options = [{
                text: poll.option1,
                votes: poll.option1_votes || 0
            },
            {
                text: poll.option2,
                votes: poll.option2_votes || 0
            },
            {
                text: poll.option3 ?? null,
                votes: poll.option3_votes || 0
            },
            {
                text: poll.option4 ?? null,
                votes: poll.option4_votes || 0
            }
        ].filter(o => o.text);

        const totalVotes = options.reduce((sum, o) => sum + o.votes, 0);
        document.getElementById('status_total_votes').textContent = totalVotes;

        options.forEach(opt => {
            const percentage = totalVotes > 0 ? ((opt.votes / totalVotes) * 100).toFixed(1) : 0;
            optionsContainer.innerHTML += `
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <span><strong>${opt.text}</strong></span>
                    <span>${opt.votes} votes (${percentage}%)</span>
                </div>
                <div class="progress" style="height: 20px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: ${percentage}%;"></div>
                </div>
            </div>
        `;
        });

        const ctx = document.getElementById('pollChart').getContext('2d');

        if (pollChart) {
            pollChart.destroy();
        }

        pollChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: options.map(o => o.text),
                datasets: [{
                    data: options.map(o => o.votes),
                    backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545'],
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });


        const modal = new bootstrap.Modal(document.getElementById('pollStatusModal'));
        modal.show();
    }
</script>



<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this poll?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" class="btn btn-danger" id="confirmDelete">Delete</a>
            </div>
        </div>
    </div>
</div>

<!-- Edit Poll Modal -->
<div class="modal fade" id="editPollModal" tabindex="-1" aria-labelledby="editPollModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editPollForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editPollModalLabel">Edit Poll</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="poll_id">
                    <div class="mb-3">
                        <label for="question" class="form-label">Question</label>
                        <input type="text" class="form-control" id="question" name="question" required>
                    </div>
                    <div class="mb-3">
                        <label for="option1" class="form-label">Option 1</label>
                        <input type="text" class="form-control" id="option1" name="option1" required>
                    </div>
                    <div class="mb-3">
                        <label for="option2" class="form-label">Option 2</label>
                        <input type="text" class="form-control" id="option2" name="option2" required>
                    </div>
                    <div class="mb-3">
                        <label for="option3" class="form-label">Option 3</label>
                        <input type="text" class="form-control" id="option3" name="option3">
                    </div>
                    <div class="mb-3">
                        <label for="option4" class="form-label">Option 4</label>
                        <input type="text" class="form-control" id="option4" name="option4">
                    </div>
                    <div class="mb-3">
                        <label for="expire_date" class="form-label">Expire Date</label>
                        <input type="date" class="form-control" id="expire_date" name="expire_date" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Poll</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Delete
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.deleteBtn');
        const confirmDelete = document.getElementById('confirmDelete');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const href = this.getAttribute('data-href');
                confirmDelete.setAttribute('href', href);
                deleteModal.show();
            });
        });
    });

    // Edit
    function openEditModal(pollData) {
        const poll = JSON.parse(pollData);

        document.getElementById('poll_id').value = poll.id;
        document.getElementById('question').value = poll.question;
        document.getElementById('option1').value = poll.option1;
        document.getElementById('option2').value = poll.option2;
        document.getElementById('option3').value = poll.option3 ?? '';
        document.getElementById('option4').value = poll.option4 ?? '';
        document.getElementById('expire_date').value = poll.expire_date.split('T')[0];

        document.getElementById('editPollForm').action = `/admin/update-poll/${poll.id}`;

        const myModal = new bootstrap.Modal(document.getElementById('editPollModal'));
        myModal.show();
    }
</script>

<!-- Polls End -->
@endsection