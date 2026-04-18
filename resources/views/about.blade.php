@extends('layouts.app')

@section('content')
<div class="container">
    <h2>API Page</h2>
        </div>
            <h2 id="api-text">Click here to access the API</h2>
            <div class="container">
            <button id="loadBtn" class="button-54">Click Me!</button>
            <div id="results" class="grid-container"></div>
</div>

<script>
document.getElementById('loadBtn').addEventListener('click', function () {
    this.style.display = 'none';
    document.getElementById('api-text').style.display = 'none';

    fetch('/api/characters')
        .then(response => response.json())
        .then(data => {
            let output = '';

            let characters = data.data || data;

            characters.forEach(char => {
                output += `
                <div class="image-card">
                        <h4>${char.name}</h4>
                        <img src="${char.imageUrl}" id="api-img" />
                        </div>
                `;
            });

            document.getElementById('results').innerHTML = output;
        })
        .catch(error => {
            console.error('Error:', error);
        });
});
</script>

@endsection