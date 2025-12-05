@extends('backend.layout.app')

@section('content')
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Slider</h4>

                    @if (count($errors))
                        @foreach ($errors->all() as $error)
                            <div class="alert alert-danger">{{ $error }}</div>
                        @endforeach
                    @endif

                    @if (session()->get('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    {{-- Edit veya yeni ekleme için route belirleme --}}
                    @php
                        $routelink = !empty($slider->id)
                            ? route('panel.slider.update', ['id' => $slider->id])
                            : route('panel.slider.store');
                    @endphp

                    {{-- Resim yüklemek için formdata --}}
                    <form action="{{ $routelink }}" class="forms-sample" method="POST" enctype="multipart/form-data">

                        @csrf

                        @if (!empty($slider->id))
                            @method('PUT')
                        @endif

                        <div class="form-group">
                            <label for="name">Başlık</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $slider->name ?? '' }}" placeholder="Slider Başlık">
                        </div>

                        <div class="form-group">
                            <label for="slogan">Slogan</label>
                            <textarea class="form-control" id="slogan" name="content" placeholder="Slider Slogan" rows="3">{{ $slider->content ?? '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="link">Link</label>
                            <input type="text" class="form-control" id="link" name="link" value="{{ $slider->link ?? '' }}" placeholder="Slider Link">
                        </div>

                        <div class="form-group">
                            <label>Resim Yükle</label>
                            <input type="file" name="image" class="file-upload-default">
                            <div class="input-group col-xs-12">
                                <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                                <span class="input-group-append">
                                    <button class="file-upload-browse btn btn-primary" type="button">Upload</button>
                                </span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="status">Durum</label>
                            @php
                                $status = $slider->status ?? '1';
                            @endphp
                            <select name="status" id="status" class="form-control">
                                <option value="0" {{ $status == '0' ? 'selected' : '' }}>Pasif</option>
                                <option value="1" {{ $status == '1' ? 'selected' : '' }}>Aktif</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary mr-2">Submit</button>
                        <button type="reset" class="btn btn-light">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
