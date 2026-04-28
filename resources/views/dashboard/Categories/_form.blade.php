 <div class="mb-3">
              <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ $Category->name ?? ''}}" required>


                            </div>
                            <div class="mb-3">

                                <label for="parent_id" class="form-label">Parent Category</label>
                                <select class="form-control" name="parent_id">
                                    <option value="">None</option>
                                    @foreach ($parentCategories as $parent)
                                        <option value="{{ $parent->id }}" {{ $Category->parent_id ?? ''== $parent->id ? 'selected' : '' }}>
                                            {{ $parent->name }}
                                            </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description">{{ $Category->description ?? '' }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="logo_image" class="form-label">Logo Image</label>
                                <input type="file" class="form-control" id="logo_image" name="logo_image">

                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="active" {{ $Category->status ?? '' == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $Category->status ?? '' == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
