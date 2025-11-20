<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Check Box</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Employee List</h2>

        <div class="row py-2 align-items-end gy-2">
            <div class="col-md-4 pb-2">
                <a href="#" class="btn btn-success w-100">Add New Employee</a>
            </div>

            <div class="col-md-8 pb-2">
                <form action="{{ url('/employee') }}" method="GET" class="input-group">
                    <select class="form-select" name="data_filter">
                        <option value="">-- Select Filter --</option>
                        <option value="name_asc" {{ ($selectedFilter ?? '') === 'name_asc' ? 'selected' : '' }}>Name Ascending</option>
                        <option value="name_desc" {{ ($selectedFilter ?? '') === 'name_desc' ? 'selected' : '' }}>Name Descending</option>
                        <option value="email_asc" {{ ($selectedFilter ?? '') === 'email_asc' ? 'selected' : '' }}>Email Ascending</option>
                        <option value="email_desc" {{ ($selectedFilter ?? '') === 'email_desc' ? 'selected' : '' }}>Email Descending</option>
                    </select>
                    <button class="btn btn-primary" type="submit">Filter</button>
                </form>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-3">
            <button type="button" class="btn btn-danger" id="deleteSelectedBtn" disabled>Delete Selected</button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;"><input type="checkbox" id="selectAll"></th>
                        <th>Name</th>
                        <th>Last Name</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Position</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td><input type="checkbox" class="selectBox" name="selected_employees[]" value="{{ $employee->id }}"></td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->last_name }}</td>
                            <td>{{ $employee->gender }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->position }}</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-primary">Edit</a>
                                <a href="#" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No employees found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const selectAll = document.getElementById('selectAll');
        const deleteBtn = document.getElementById('deleteSelectedBtn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        function getSelectableCheckboxes() {
            return Array.from(document.querySelectorAll('.selectBox'));
        }

        function updateDeleteButtonState() {
            const anyChecked = getSelectableCheckboxes().some((checkbox) => checkbox.checked);
            deleteBtn.disabled = !anyChecked;
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                getSelectableCheckboxes().forEach((checkbox) => {
                    checkbox.checked = this.checked;
                });
                updateDeleteButtonState();
            });
        }

        getSelectableCheckboxes().forEach((checkbox) => {
            checkbox.addEventListener('change', () => {
                if (!checkbox.checked && selectAll) {
                    selectAll.checked = false;
                }
                updateDeleteButtonState();
            });
        });

        async function sendBulkDelete(ids) {
            const response = await fetch('{{ route('employee.destroyMany') }}', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken ?? '',
                },
                body: JSON.stringify({ ids }),
            });

            if (!response.ok) {
                const text = await response.text();
                throw new Error(text || 'Request failed');
            }

            return response.json();
        }

        deleteBtn?.addEventListener('click', async () => {
            const selectedIds = getSelectableCheckboxes()
                .filter((checkbox) => checkbox.checked)
                .map((checkbox) => checkbox.value);

            if (!selectedIds.length || !confirm('Delete selected employees?')) {
                return;
            }

            deleteBtn.disabled = true;
            deleteBtn.textContent = 'Deleting...';

            try {
                await sendBulkDelete(selectedIds);
                window.location.reload();
            } catch (error) {
                console.error(error);
                alert('Deletion failed. See console for details.');
                deleteBtn.disabled = false;
                deleteBtn.textContent = 'Delete Selected';
            }
        });
    </script>
</body>

</html>
