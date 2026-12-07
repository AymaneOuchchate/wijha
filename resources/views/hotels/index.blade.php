@extends('layouts.app')

@section('content')
<style>
    .hotels-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .hotels-header {
        text-align: center;
        margin-bottom: 40px;
        padding: 30px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        animation: fadeInDown 0.8s ease-out;
    }

    .hotels-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .hotels-header .subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-top: 10px;
    }

    .hotels-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .hotel-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        animation: fadeInUp 0.8s ease-out;
        position: relative;
        overflow: hidden;
    }

    .hotel-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .hotel-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.12);
    }

    .card-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f8fafc;
    }

    .location-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #ff6b6b, #ee5a24);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
    }

    .location-icon svg {
        width: 24px;
        height: 24px;
        fill: white;
    }

    .card-title h3 {
        font-size: 1.4rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0 0 8px 0;
        line-height: 1.3;
    }

    .type-badge {
        display: inline-block;
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 20px;
    }

    .info-item {
        background: #f8fafc;
        padding: 15px;
        border-radius: 12px;
        border-left: 4px solid #667eea;
    }

    .info-item .label {
        font-size: 0.85rem;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-item .value {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        word-break: break-word;
    }

    .coordinates {
        background: linear-gradient(135deg, #a8edea, #fed6e3);
        padding: 20px;
        border-radius: 15px;
        text-align: center;
        margin-top: 20px;
    }

    .coordinates .label {
        font-size: 0.9rem;
        font-weight: 500;
        color: #4a5568;
        margin-bottom: 8px;
    }

    .coordinates .coords {
        font-family: 'Monaco', 'Courier New', monospace;
        font-size: 1.1rem;
        font-weight: 600;
        color: #2d3748;
        background: rgba(255,255,255,0.7);
        padding: 8px 15px;
        border-radius: 8px;
        display: inline-block;
        margin-bottom: 10px;
    }

    .map-link {
        display: inline-flex;
        align-items: center;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 10px 18px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .map-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .map-link svg {
        width: 16px;
        height: 16px;
        margin-right: 8px;
        fill: currentColor;
    }

    .no-results {
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .no-results svg {
        width: 80px;
        height: 80px;
        margin-bottom: 20px;
        opacity: 0.5;
        fill: currentColor;
    }

    .no-results h2 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 10px;
        color: #2d3748;
    }

    .no-results p {
        font-size: 1rem;
        opacity: 0.8;
    }

    .results-count {
        text-align: center;
        margin-bottom: 30px;
        padding: 15px;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 12px;
        color: #667eea;
        font-weight: 500;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .hotels-container {
            padding: 15px;
        }
        
        .hotels-header h1 {
            font-size: 2rem;
        }
        
        .hotels-grid {
            grid-template-columns: 1fr;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .hotel-card {
            padding: 20px;
        }

        .card-header {
            flex-direction: column;
            text-align: center;
        }

        .location-icon {
            margin-right: 0;
            margin-bottom: 15px;
        }
    }
</style>

<div class="hotels-container">
    <div class="hotels-header">
        <h1>Résultats pour votre recherche</h1>
        <div class="subtitle">Découvrez des destinations exceptionnelles</div>
    </div>
    
    @if(count($ville) > 0)
        <div class="results-count">
            {{ count($ville) }} {{ count($ville) > 1 ? 'destinations trouvées' : 'destination trouvée' }}
        </div>
        
        <div class="hotels-grid">
            @foreach($ville as $result)
                <div class="hotel-card">
                    <div class="card-header">
                        <div class="location-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                        </div>
                        <div class="card-title">
                            <h3>{{ $result['name'] ?? 'Nom non disponible' }}</h3>
                            @if(isset($result['type']) && $result['type'])
                                <span class="type-badge">{{ $result['type'] }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-grid">
                        @if(isset($result['document_id']) && $result['document_id'])
                            <div class="info-item">
                                <div class="label">Document ID</div>
                                <div class="value">{{ $result['document_id'] }}</div>
                            </div>
                        @endif
                        
                        @if(isset($result['data_type']) && $result['data_type'])
                            <div class="info-item">
                                <div class="label">Type de données</div>
                                <div class="value">{{ $result['data_type'] }}</div>
                            </div>
                        @endif
                        
                        @if(isset($result['scope']) && $result['scope'])
                            <div class="info-item">
                                <div class="label">Portée</div>
                                <div class="value">{{ ucfirst($result['scope']) }}</div>
                            </div>
                        @endif
                        
                        @if(isset($result['value']) && $result['value'])
                            <div class="info-item">
                                <div class="label">Valeur</div>
                                <div class="value">{{ $result['value'] }}</div>
                            </div>
                        @endif
                    </div>

                    @if(isset($result['coords']) && $result['coords'])
                        @php
                            $coords = explode(',', $result['coords']);
                            $lat = isset($coords[0]) ? trim($coords[0]) : null;
                            $lng = isset($coords[1]) ? trim($coords[1]) : null;
                        @endphp
                        
                        <div class="coordinates">
                            <div class="label">Coordonnées géographiques</div>
                            <div class="coords">{{ $result['coords'] }}</div>
                            
                            @if($lat && $lng)
                                <div>
                                    <a href="https://www.google.com/maps?q={{ $lat }},{{ $lng }}" 
                                       target="_blank" 
                                       class="map-link">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                        </svg>
                                        Voir sur la carte
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="no-results">
            <svg viewBox="0 0 24 24">
                <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
            </svg>
            <h2>Aucun résultat trouvé</h2>
            <p>Essayez de rechercher une autre destination</p>
        </div>
    @endif
</div>
@endsection