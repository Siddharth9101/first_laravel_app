<div class="form-group">
            <label for="{{$name}}">{{$label}}</label>
            <input type="{{$type}}" id="{{$name}}" name="{{$name}}" class="form-control" value="{{old($name)}}">
            <span class="text-danger">
                @error($name)
                    {{$message}}
                @enderror
            </span>
</div>