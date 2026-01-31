@extends('frontend.layouts.app')
@section('title', 'About Us')
@section('content')

<main> <!-- ============================ about body ==================== -->

  <!-- hero banner -->
  <div class="w-full h-[35vh] bg-no-repeat bg-center flex justify-center items-center" style="
        background-image: url(https://images.pexels.com/photos/1416530/pexels-photo-1416530.jpeg);
      ">
    <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold" style="background: linear-gradient(181deg, #05162a, #000000a1)">
      About Us
    </h1>
  </div>

  <section class="w-11/12 max-w-6xl mx-auto text-center py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 text-gray-700 items-center gap-8">
      <div>
        <h1 class="text-5xl font-bold py-5 text-start">Our <span class="animated_text">Mission</span> </h1>
        <div>
          <p class="text-justify	">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dignissimos omnis error
            doloribus iusto
            consequuntur, alias, ratione corporis sit consequatur suscipit autem placeat voluptates? Consectetur minus
            molestiae quaerat aliquam modi natus sed veritatis aperiam eveniet dignissimos soluta eum aut cumque
            ipsam, inventore quae officiis, veniam, beatae atque iusto recusandae minima. Error itaque, praesentium
            voluptatibus beatae nulla dolorum saepe cumque ipsa porro autem dicta doloribus, suscipit, repellat nemo
            eligendi harum eveniet. Modi a nisi repellendus dolorum labore totam cupiditate delectus necessitatibus
            sequi impedit laboriosam deleniti in porro, reiciendis temporibus maxime, consequatur voluptas ullam
            soluta eos esse! Commodi est incidunt quaerat doloribus sequi!</p>
        </div>
      </div>
      <div>
        <div class="grid grid-cols-2 gap-4">
          <img class="rounded shadow" src="{{asset('frontend/assets/images/pexels-christina-morillo-1181622.jpg')}}" alt="">
          <img class="rounded shadow" src="{{asset('frontend/assets/images/pexels-fauxels-3184296.jpg')}}" alt="">
        </div>
        <div class="pt-5 rounded-md overflow-hiiden">
          <img class="rounded shadow" src="{{asset('frontend/assets/images/israel-andrade-YI_9SivVt_s-unsplash.jpg')}}" alt="">
        </div>
      </div>
    </div>
  </section>

  <section class="w-11/12 max-w-6xl mx-auto text-center">
    <div class="text-center mb-5 mt-10">
      <!-- <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl capitalize">
          About <span class="animated_text">Our Company</span>
          <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
        </h1> -->
    </div>


    <!-- <div class="max-w-6xl w-11/12 mx-auto my-12">
        <div class="flex flex-col">
          <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 sm:px-6 lg:px-8">
              <div class="overflow-hidden">
                <table class="min-w-full border text-center text-sm font-light text-[12px] sm:text-sm">
                  <tbody>
                    <tr class="border-b">
                      <th class="border-r px-6 py-2 sm:py-4 text-start w-1/4 whitespace-nowrap">
                        Name of Company
                      </th>
                      <td style="font-weight: 400" class="border-r whitespace-nowrap px-6 py-2 sm:py-4 text-start">
                        Spinner Tech
                      </td>
                    </tr>
                    <tr class="border-b">
                      <th class="border-r px-6 py-2 sm:py-4 text-start w-1/4 whitespace-nowrap">
                        Year Established
                      </th>
                      <td style="font-weight: 400" class="border-r whitespace-nowrap px-6 py-2 sm:py-4 text-start">
                        2018
                      </td>
                    </tr>
                    <tr class="border-b">
                      <th class="border-r px-6 py-2 sm:py-4 text-start w-1/4 whitespace-nowrap">
                        Type of Business
                      </th>
                      <td style="font-weight: 400" class="border-r whitespace-nowrap px-6 py-2 sm:py-4 text-start">
                        Private Company
                      </td>
                    </tr>
                    <tr class="border-b">
                      <th class="border-r px-6 py-2 sm:py-4 text-start w-1/4 whitespace-nowrap">
                        Business Function
                      </th>
                      <td style="font-weight: 400" class="border-r whitespace-nowrap px-6 py-2 sm:py-4 text-start">
                        Website Development, Mobile App Development, Game Developement, <br /> Blockchain (NFT, Swap,
                        Token),
                        Python AI and Machine Learning
                      </td>
                    </tr>
                    <tr class="border-b">
                      <th class="border-r px-6 py-2 sm:py-4 text-start w-1/4 whitespace-nowrap">
                        Founders
                      </th>
                      <td style="font-weight: 400" class="border-r whitespace-nowrap px-6 py-2 sm:py-4 text-start">
                        Sabbir Al Mamun
                      </td>
                    </tr>
                    <tr class="border-b">
                      <th class="border-r px-6 py-2 sm:py-4 text-start w-1/4 whitespace-nowrap">
                        Corporate Office Address
                      </th>
                      <td style="font-weight: 400" class="border-r whitespace-nowrap px-6 py-2 sm:py-4 text-start">
                        <p>
                          <span class="font-semibold">1.</span> House: 4, Road:
                          3, Block: J, Banasree, Rampura, Dhaka
                        </p>
                        <p>
                          <span class="font-semibold">2.</span> Beside SANMAR,
                          House: 107, Road:9 O.R. Nizam Rd, Chattogram 4203
                        </p>
                      </td>
                    </tr>
                    <tr class="border-b">
                      <th class="border-r px-6 py-2 sm:py-4 text-start w-1/4 whitespace-nowrap">
                        Website Address
                      </th>
                      <td style="font-weight: 400" class="border-r whitespace-nowrap px-6 py-2 sm:py-4 text-start">
                        http://www.spinnertech.dev/
                      </td>
                    </tr>
                    <tr class="border-b">
                      <th class="border-r px-6 py-2 sm:py-4 text-start w-1/4 whitespace-nowrap">
                        Email
                      </th>
                      <td style="font-weight: 400" class="border-r whitespace-nowrap px-6 py-2 sm:py-4 text-start">
                        spinnertechworld@gmail.com
                      </td>
                    </tr>
                    <tr class="border-b">
                      <th class="border-r px-6 py-2 sm:py-4 text-start w-1/4 whitespace-nowrap">
                        Phone
                      </th>
                      <td style="font-weight: 400" class="border-r whitespace-nowrap px-6 py-2 sm:py-4 text-start">
                        0182-6580-966
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div> -->
  </section>

  <section>
    <!-- title -->
    <div class="text-center mb-5 mt-10">
      <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl">
        Our <span class="animated_text">Leaders</span>
        <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
      </h1>
    </div>

    <!-- team member -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 w-11/12 max-w-6xl mx-auto mt-8 mb-12 gap-4">
      <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
        <img src="{{asset('frontend/assets/images/ceo.jpg')}}" alt="" class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full wow fadeIn" />

        <div class="p-5 text-center">
          <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
            Sabbir Ahmed Mamun
          </h5>
          <p class="mb-3 font-normal text-[14px] text-gray-400">
            CEO
          </p>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
        <img src="{{asset('frontend/assets/images/file.jpg')}}" alt="" class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

        <div class="p-5 text-center">
          <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
            Sourav Newaz
          </h5>
          <p class="mb-3 font-normal text-[14px] text-gray-400">
            Manager
          </p>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
        <img src="{{asset('frontend/assets/images/people3.jpg')}}" alt="" class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

        <div class="p-5 text-center">
          <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
            Sazzad-Ul Ahmed Kafi
          </h5>
          <p class="mb-3 font-normal text-[14px] text-gray-400">
            Marketing Manager
          </p>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
        <img src="{{asset('frontend/assets/images/people3.jpg')}}" alt="" class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

        <div class="p-5 text-center">
          <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
            Sajedul Islam
          </h5>
          <p class="mb-3 font-normal text-[14px] text-gray-400">
            Software Enginner
          </p>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
        <img src="{{asset('frontend/assets/images/shamim.jpg')}}" alt="" class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

        <div class="p-5 text-center">
          <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
            Md Ziaur Rahman Shamim
          </h5>
          <p class="mb-3 font-normal text-[14px] text-gray-400">
            Software Enginner
          </p>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
        <img src="{{asset('frontend/assets/images/sudipto.jpg')}}" alt="" class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

        <div class="p-5 text-center">
          <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
            Sudipto Sarkar
          </h5>
          <p class="mb-3 font-normal text-[14px] text-gray-400">
            Software Enginner
          </p>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-lg shadow p-3 wow fadeInDown">
        <img src="{{asset('frontend/assets/images/b4c90052-9df1-45a8-9ef8-b419db6608d7.jpg')}}" alt="" class="w-[150px] h-[150px] mx-auto rounded-tl-full rounded-tr-full rounded-br-full" />

        <div class="p-5 text-center">
          <h5 class="font-semibold tracking-tight text-gray-900 text-lg">
            Abir Hasan
          </h5>
          <p class="mb-3 font-normal text-[14px] text-gray-400">
            Software Enginner
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ====================== our clients =============== -->
  <section>
    <div class="text-center mb-5 mt-10">
      <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl">
        Our <span class="animated_text">Clients</span>
        <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
      </h1>
    </div>

    <div class="w-11/12 max-w-6xl mx-auto mb-16 mt-8">
      <div class="flex flex-wrap justify-center items-center gap-5">
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/biogen-logo-232x130-1.jpg')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/The-BASE_Logo-e1597697556735.png')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/biogen-logo-232x130-1.jpg')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/The-BASE_Logo-e1597697556735.png')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/biogen-logo-232x130-1.jpg')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/deloitte-logo.jpg')}}" alt="" class="max-w-[120px] client__img">
        </div>
        <div class="h-40 w-40 flex justify-center items-center clientImg__wrapper rounded-md wow fadeInDown" style="box-shadow: 0px 0px 8px rgba(0,0,142,.1098039216);">
          <img src="https://www.thecastlegrp.com/wp-content/uploads/2022/06/The-BASE_Logo-e1597697556735.png')}}" alt="" class="max-w-[120px] client__img">
        </div>
      </div>
    </div>
  </section>

  <!-- floating buttons -->
  <div class="flex flex-col fixed top-1/2 right-5 -translate-y-1/2 gap-5 z-50">


    <a href="https://api.whatsapp.com/send?phone=+8801328212606&amp;text=Hello%21%20Would%20you%20like%20to%20help%20me?" class="scl_link whatsapp_link" target="_blank">
      <img src="{{asset('frontend/assets/images/whatsapp.png')}}" alt="" class="w-[45px]" />
    </a>
    <a href="tg://resolve?domain=spinnertechbd" target="_blank">
      <img src="{{asset('frontend/assets/images/telegram.png')}}" alt="" class="w-[45px]" />
    </a>
    <a href="https://m.me/spinnertechlimited" target="_blank">
      <img src="{{asset('frontend/assets/images/messenger.png')}}" alt="" class="w-[45px]" />
    </a>
  </div>
</main>

@endsection