@foreach($nodes as $node)
  <option value="{{ $node->id }}">{{ str_repeat('— ', $level) . $node->name }}</option>
  @if($node->children->isNotEmpty())
    @include('mail.partials.folder-options', ['nodes'=>$node->children, 'level'=>$level+1])
  @endif
@endforeach
