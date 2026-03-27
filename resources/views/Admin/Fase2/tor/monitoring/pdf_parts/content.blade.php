<div class="main-content">
    @foreach($template->sections as $section)
        <div class="section">
            <div class="section-title">{{ $section->title }}</div>
            <div class="content">
                @php $ans = $submissions[$section->id] ?? null; @endphp
                
                @if(!$ans)
                    <p style="color: #ccc;">(Kosong)</p>
                @elseif($section->type == 'text' || $section->type == 'textarea')
                    <div class="prose">{!! $ans->content !!}</div>
                @elseif($section->type == 'table' && is_array($ans->content))
                    <table>
                        <thead>
                            <tr>
                                @foreach($section->config['columns'] as $col)
                                    <th>{{ $col }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ans->content as $row)
                                <tr>
                                    @foreach($row as $cell)
                                        <td>{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @elseif($section->type == 'image' && $ans->file_path)
                    <div style="text-align: center; margin-top: 15px;">
                        <img src="{{ public_path('storage/' . $ans->file_path) }}" class="img-preview">
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
