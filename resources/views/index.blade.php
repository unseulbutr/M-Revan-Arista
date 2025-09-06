@extends('welcome')
@section('content')
<h2>Menu</h2>

<main></main>
    <section>
        <a href="{{url('/menus/create')}}">Add data</a>
                @foreach ($menus as $item)
                    <td>{{$loop->iteration}}</td>
                    <td>{{$item->name}}</td>
                    <td>{{$item->category}}</td>
                    <td><{{$item->price}}</td>
                    <td><{{$item->description}}</td>
                    <td>
                        <a href="{{url('menus/edit', $item->id)}}">Edit</a>
                        <form action="{{url('/menus/destroy', $item->id)}}" method="POST">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('are you sure?')">Delete</button>
                        </form>
                        <a href="{{url('/menus/show', $item->id)}}">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </section>
</main>
@endsection