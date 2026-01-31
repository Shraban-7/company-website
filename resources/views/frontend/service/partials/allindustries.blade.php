@foreach ($industries as $industry)
    <div class="bgChangeOnHover bg-white w-[165px] md:w-[200px] h-[155px] flex justify-center items-center gap-4 p-4 rounded flex-col wow fadeInDown span-col-1"
        data-wow-delay=".1s">
        <div
            class="w-[60px] relative h-[60px] rounded-md bg-gradient-to-tr from-[#AAFFF1] to-[#BBFFCE] flex justify-center items-center">
            <!-- <i class="fa-solid fa-microchip text-[#2FC755] text-4xl"></i> -->
            <i>{{ $industry->icon_path }}</i>
        </div>
        <p class="relative">{{ $industry->title }}</p>
    </div>
@endforeach
