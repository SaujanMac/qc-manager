<div class="form-grid">
    <div class="form-field">
        <label class="form-label" for="id">#ID</label>
        <input
            class="form-control @error('id') form-control--invalid @enderror"
            id="id"
            name="id"
            type="text"
            value="{{ old('id', $testCase->getKey()) }}"
            required
            @if ($errors->has('id')) aria-invalid="true" aria-describedby="id-error" @endif
        >
        @error('id')
            <p class="form-error" id="id-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="name">Name</label>
        <input
            class="form-control @error('name') form-control--invalid @enderror"
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $testCase->name) }}"
            maxlength="255"
            required
            @if ($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif
        >
        @error('name')
            <p class="form-error" id="name-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="test_type">Test type</label>
        <input
            class="form-control @error('test_type') form-control--invalid @enderror"
            id="test_type"
            name="test_type"
            type="text"
            value="{{ old('test_type', $testCase->test_type) }}"
            maxlength="100"
            required
            @if ($errors->has('test_type')) aria-invalid="true" aria-describedby="test-type-error" @endif
        >
        @error('test_type')
            <p class="form-error" id="test-type-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="reference_id">Reference ID <span>(optional)</span></label>
        <input
            class="form-control @error('reference_id') form-control--invalid @enderror"
            id="reference_id"
            name="reference_id"
            type="text"
            value="{{ old('reference_id', $testCase->reference_id) }}"
            maxlength="255"
            @if ($errors->has('reference_id')) aria-invalid="true" aria-describedby="reference-id-error" @endif
        >
        @error('reference_id')
            <p class="form-error" id="reference-id-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-field">
        <label class="form-label" for="build_version">Build version <span>(optional)</span></label>
        <input
            class="form-control @error('build_version') form-control--invalid @enderror"
            id="build_version"
            name="build_version"
            type="text"
            value="{{ old('build_version', $testCase->build_version) }}"
            maxlength="100"
            @if ($errors->has('build_version')) aria-invalid="true" aria-describedby="build-version-error" @endif
        >
        @error('build_version')
            <p class="form-error" id="build-version-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-field form-field--full">
        <label class="form-label" for="description">Description <span>(optional)</span></label>
        <textarea
            class="form-control form-control--textarea @error('description') form-control--invalid @enderror"
            id="description"
            name="description"
            rows="3"
            @if ($errors->has('description')) aria-invalid="true" aria-describedby="description-error" @endif
        >{{ old('description', $testCase->description) }}</textarea>
        @error('description')
            <p class="form-error" id="description-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-field form-field--full">
        <label class="form-label" for="steps_to_execute">Steps to execute</label>
        <textarea
            class="form-control form-control--textarea @error('steps_to_execute') form-control--invalid @enderror"
            id="steps_to_execute"
            name="steps_to_execute"
            rows="5"
            required
            @if ($errors->has('steps_to_execute')) aria-invalid="true" aria-describedby="steps-error" @endif
        >{{ old('steps_to_execute', $testCase->steps_to_execute) }}</textarea>
        @error('steps_to_execute')
            <p class="form-error" id="steps-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-field form-field--full">
        <label class="form-label" for="expected_result">Expected result</label>
        <textarea
            class="form-control form-control--textarea @error('expected_result') form-control--invalid @enderror"
            id="expected_result"
            name="expected_result"
            rows="4"
            required
            @if ($errors->has('expected_result')) aria-invalid="true" aria-describedby="expected-result-error" @endif
        >{{ old('expected_result', $testCase->expected_result) }}</textarea>
        @error('expected_result')
            <p class="form-error" id="expected-result-error">{{ $message }}</p>
        @enderror
    </div>
</div>
