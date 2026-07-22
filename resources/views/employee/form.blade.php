<div class="mb-3">
    <label>Nama</label>
    <input
        type="text"
        name="name"
        class="form-control"
        value="{{ old('name', $employee->name ?? '') }}">

    @error('name')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label>Email</label>
    <input
        type="email"
        name="email"
        class="form-control"
        value="{{ old('email', $employee->email ?? '') }}">

    @error('email')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label>No HP</label>
    <input
        type="text"
        name="phone"
        class="form-control"
        value="{{ old('phone', $employee->phone ?? '') }}">
</div>

<div class="mb-3">
    <label>Department</label>
    <input
        type="text"
        name="department"
        class="form-control"
        value="{{ old('department', $employee->department ?? '') }}">
</div>

<div class="mb-3">
    <label>Position</label>
    <input
        type="text"
        name="position"
        class="form-control"
        value="{{ old('position', $employee->position ?? '') }}">
</div>