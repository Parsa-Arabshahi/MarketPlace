<label for="name">Name</label>
<input id="name" name="name" value="{{ old('name',$product->name ?? '') }}" class="form-control mb-3" required>
<label for="description">Description</label>
<textarea id="description" name="description" class="form-control mb-3">{{ old('description',$product->description ?? '') }}</textarea>
<label for="price_toman">Price in Toman (49000 = 49,000 Toman)</label>
<input id="price_toman" type="number" name="price_toman" min="1" value="{{ old('price_toman',$product->price_toman ?? '') }}" class="form-control mb-3" required>
<label for="stock">Stock</label>
<input id="stock" type="number" name="stock" min="0" value="{{ old('stock',$product->stock ?? 0) }}" class="form-control mb-3" required>
<button class="btn btn-primary">Save</button>
<a class="btn btn-secondary" href="{{ route('seller.products.index') }}">Cancel</a>
