@foreach($nodes as $node)
  <li class="pl-{{ $level * 4 }}">
    <a href="{{ route('folders.show', $node) }}"
       class="flex items-center gap-2 px-3 py-1 rounded
              {{ ($activeCustom === $node->id) ? 'bg-pjGreen text-white' : 'text-gray-700 hover:bg-gray-100' }}">
      <span>📁</span><span>{{ $node->name }}</span>
    </a>
    @if($node->children->isNotEmpty())
      @include('mail.partials.folder-tree', ['nodes'=>$node->children,'level'=>$level+1,'activeCustom'=>$activeCustom])
    @endif
  </li>
@endforeach
