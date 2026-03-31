@foreach ( $cursos as $curso )
    <h3>Nome:{{$curso->nome }}</h3>
    <h3>horario:{{$curso->horario }}</h3>
@endforeach