@foreach ( $alunos as $aluno )
    <h3>Nome:{{$aluno->nome }}</h3>
    <h3>telefone:{{$aluno->telefone }}</h3>
    <h3>email:{{$aluno->email }}</h3>
@endforeach