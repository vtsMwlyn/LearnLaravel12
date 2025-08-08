<x-layout.main>
    <h1 class="text-xl font-bold">Create Product</h1>

    <form action="{{ route('store-product') }}" method="post" class="mt-8 w-1/2 flex flex-col item-stretch gap-4">
        @csrf

        <x-input type="text" name="name" placeholder="Product name" />
        <x-input type="text" name="variant" placeholder="Product variant" />
        <x-input type="number" name="price" placeholder="Product price" />
        <x-input type="number" name="stock" placeholder="Product stock" />

        <p class="mt-4">Choose category:</p>
        @foreach ($categories as $c)
            <div class="flex items-center gap-2">
                <input type="checkbox" name="category_id[]" id="cb{{ $loop->iteration }}" value="{{ $c->id }}">
                <label for="cb{{ $loop->iteration }}">{{ $c->name }}</label>
            </div> 
        @endforeach

        <x-button type="submit" class="bg-blue-600">Submit</x-button>
    </form>
</x-layout.main>
