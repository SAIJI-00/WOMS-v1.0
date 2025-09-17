<form id="eval-ipw-modalForm" {{ $attributes->merge(['class']) }}
    class="relative max-h-screen bg-white rounded-md overflow-hidden flex flex-col">
    @csrf
    @method('POST')

    <!-- Form Header -->
    <div class="p-4 border-b">
        <label class="text-xl font-semibold">Evaluate In-progress Work</label>
    </div>
    <!-- Form Content -->
    <div class="p-4 overflow-y-auto flex-grow mb-16">
        <input type="hidden" name="ara_id" id="eval-ipw-ara_id" class="ara_id">
        <input type="hidden" name="pra_id" id="eval-ipw-pra_id" />
        <input type="hidden" name="sr_id" id="eval-requester_id">
        <input type="hidden" name="personnel_id" id="eval-personnel_id">
        <div class="hs-accordion-group">
            <div class="hs-accordion active" id="hs-basic-with-arrow-heading-one">
                <button type="button"
                    class="hs-accordion-toggle hs-accordion-active:text-green-600 py-3 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 focus:outline-none focus:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none"
                    aria-expanded="true" aria-controls="hs-basic-with-arrow-collapse-one">
                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>
                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m18 15-6-6-6 6"></path>
                    </svg>
                    Withdrawed materials
                </button>
                <div id="hs-basic-with-arrow-collapse-one"
                    class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300" role="region"
                    aria-labelledby="hs-basic-with-arrow-heading-one">
                    <div class="mb-4">
                        <h1>Available Materials</h1>
                        <table id="ipw-materials" class="table w-full text-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Stocks</th>
                                    <th>Unit</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                        <h1>Withdrawn Materials</h1>
                        <table id="ipw-withdrawnmaterials" class="table w-full text-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Stocks</th>
                                    <th>Unit</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>

            <div class="hs-accordion" id="hs-basic-with-arrow-heading-two">
                <button type="button"
                    class="hs-accordion-toggle hs-accordion-active:text-green-600 py-3 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 focus:outline-none focus:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none"
                    aria-expanded="false" aria-controls="hs-basic-with-arrow-collapse-two">
                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>
                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m18 15-6-6-6 6"></path>
                    </svg>
                    Add documentation images
                </button>
                <div id="hs-basic-with-arrow-collapse-two"
                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                    role="region" aria-labelledby="hs-basic-with-arrow-heading-two">
                    <div class="mb-4">
                        <div>
                            <select id="workphase" name="work_phase"
                                class="eval-ipw-remarks mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="" disabled selected>Select Work Phase</option>
                                <option value="before">Before</option>
                                <option value="after">After</option>
                            </select>
                            <h1 for="uplaodimage" class="text-base text-gray-700 py-2 uppercase">Upload image</h1>
                            <input type="file" class="filepond" name="file" id="filepond" multiple
                                data-max-file-size="10MB" data-max-files="2" accept=".jpeg, .jpg, .png" require>
                            <button type="button" id="uploadImageBtn"
                                class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">Upload</button>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-2">Image to be upload must be png, jpg and jpeg format, with a
                            file size of 10MB (before and after must contain 2 images each)</p>
                        <label for="before_images" class="block font-semibold">Before</label>
                        <div id="imageGallery-before"
                            class="image-gallery-before grid grid-cols-3 gap-2 bg-white p-3 editable-before">
                            <!-- Images for the "before" work phase will be inserted here -->
                        </div>
                        <label for="after_images" class="block font-semibold mt-4">After</label>
                        <div id="imageGallery-after" class="image-gallery-after grid grid-cols-3 gap-2 bg-white p-3 editable-after">
                            <!-- Images for the "after" work phase will be inserted here -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="hs-accordion" id="hs-basic-with-arrow-heading-three">
                <button type="button"
                    class="hs-accordion-toggle hs-accordion-active:text-green-600 py-3 inline-flex items-center gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 focus:outline-none focus:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none"
                    aria-expanded="false" aria-controls="hs-basic-with-arrow-collapse-three">
                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>
                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m18 15-6-6-6 6"></path>
                    </svg>
                    Add complete remarks
                </button>
                <div id="hs-basic-with-arrow-collapse-three"
                    class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                    role="region" aria-labelledby="hs-basic-with-arrow-heading-three">
                    <div class="mb-4">
                        <label for="dropdown1" class="block text-sm font-medium text-gray-700">Select/Type Completed Work
                            Remarks</label>
                        <x-customization-content-fetch :category="'completedworkR'" :trigger="'eval-ipwTextarea'" :name="'remarks'" :placeholder="'Type your remarks here...'" />
                        {{-- <textarea name="remarks" rows="3" maxlength="100" id="eval-ipwTextarea"
                            class="textarea eval-ipw-remarks mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-600 focus:border-green-600"
                            placeholder="Enter your message"></textarea>
                        <p class="textarea-count-display w-full flex justify-end px-3"><span
                                class="charCount">0</span>/100</p> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Footer Buttons -->
    <div class="sticky bottom-0 bg-white border-t p-4 flex justify-end space-x-4 z-10">
        <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600"
            id="evalipcloseassignedrequest">Close</button>
        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600"
            id="submitassignedrequest">Submit</button>
    </div>
</form>
