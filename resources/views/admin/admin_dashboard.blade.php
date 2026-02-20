@extends('layouts.admin.squellette')
@section('title', 'Tableau de bord - Admin')
@section('content')

    <!-- ── STAT CARDS ── -->
    <div class="stats-grid">

      <div class="stat-card blue">
        <div class="stat-top">
          <div class="stat-icon">💰</div>
          <span class="stat-badge up">↑ +18.4%</span>
        </div>
        <div class="stat-value" id="rev-val">0</div>
        <div class="stat-label">Chiffre d'affaires</div>
        <div class="stat-sub">vs 1 284 500 FCFA le mois dernier</div>
      </div>

      <div class="stat-card green">
        <div class="stat-top">
          <div class="stat-icon">📦</div>
          <span class="stat-badge up">↑ +9.2%</span>
        </div>
        <div class="stat-value" id="ord-val">0</div>
        <div class="stat-label">Commandes ce mois</div>
        <div class="stat-sub">12 en attente de traitement</div>
      </div>

      <div class="stat-card orange">
        <div class="stat-top">
          <div class="stat-icon">👥</div>
          <span class="stat-badge up">↑ +32</span>
        </div>
        <div class="stat-value" id="usr-val">0</div>
        <div class="stat-label">Clients inscrits</div>
        <div class="stat-sub">32 nouveaux cette semaine</div>
      </div>

      <div class="stat-card purple">
        <div class="stat-top">
          <div class="stat-icon">🛒</div>
          <span class="stat-badge down">↓ -3.1%</span>
        </div>
        <div class="stat-value" id="cart-val">0</div>
        <div class="stat-label">Paniers actifs</div>
        <div class="stat-sub">Taux de conversion : 68.4%</div>
      </div>

    </div>

    <!-- ── MID ROW ── -->
    <div class="mid-row">

      <!-- Chart Card -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <div class="card-dot" style="background:var(--accent);"></div>
            Revenus & Commandes — 7 derniers jours
          </div>
          <div class="card-action">Voir tout →</div>
        </div>
        <div class="chart-wrap">
          <div class="chart-labels">
            <div class="chart-label"><div class="chart-dot" style="background:var(--accent);"></div> Revenus (FCFA)</div>
            <div class="chart-label"><div class="chart-dot" style="background:var(--green);"></div> Commandes</div>
          </div>
          <svg class="chart-svg" id="chart" height="200" viewBox="0 0 700 200" preserveAspectRatio="none"></svg>
        </div>
      </div>

      <!-- Activity Card -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <div class="card-dot" style="background:var(--orange);"></div>
            Activité récente
          </div>
          <div class="card-action">Tout voir →</div>
        </div>
        <div class="activity-list">
          <div class="activity-item">
            <div class="act-icon" style="background:rgba(0,229,160,0.1);color:var(--green);">✓</div>
            <div class="act-body">
              <div class="act-text"><strong>Commande #1042</strong> livrée avec succès</div>
              <div class="act-time">Il y a 4 min</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="act-icon" style="background:rgba(0,194,255,0.1);color:var(--accent);">👤</div>
            <div class="act-body">
              <div class="act-text"><strong>Fatou Sow</strong> vient de s'inscrire</div>
              <div class="act-time">Il y a 12 min</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="act-icon" style="background:rgba(255,159,67,0.1);color:var(--orange);">📦</div>
            <div class="act-body">
              <div class="act-text">Stock bas — <strong>Chemise Wax XL</strong> (2 restants)</div>
              <div class="act-time">Il y a 28 min</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="act-icon" style="background:rgba(255,77,109,0.1);color:var(--red);">✗</div>
            <div class="act-body">
              <div class="act-text"><strong>Commande #1039</strong> annulée par le client</div>
              <div class="act-time">Il y a 1h 05min</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="act-icon" style="background:rgba(167,139,250,0.1);color:var(--purple);">💳</div>
            <div class="act-body">
              <div class="act-text">Paiement Wave reçu — <strong>47 500 FCFA</strong></div>
              <div class="act-time">Il y a 1h 42min</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="act-icon" style="background:rgba(0,229,160,0.1);color:var(--green);">🛒</div>
            <div class="act-body">
              <div class="act-text"><strong>Moussa Diallo</strong> a ajouté 3 articles au panier</div>
              <div class="act-time">Il y a 2h 10min</div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- ── BOTTOM ROW ── -->
    <div class="bottom-row">

      <!-- Orders Table -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <div class="card-dot" style="background:var(--red);"></div>
            Dernières commandes
          </div>
          <div class="card-action">Voir tout →</div>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>#ID</th>
                <th>Client</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="td-id">#1042</td>
                <td><div class="td-customer"><div class="mini-avatar" style="background:linear-gradient(135deg,#e63946,#ff6b6b);">AM</div><span class="td-name">Aïssatou M.</span></div></td>
                <td class="td-amount">85 000 FCFA</td>
                <td><span class="status-pill pill-livree">Livrée</span></td>
                <td style="font-family:var(--mono);font-size:0.72rem;">17/02/2026</td>
              </tr>
              <tr>
                <td class="td-id">#1041</td>
                <td><div class="td-customer"><div class="mini-avatar" style="background:linear-gradient(135deg,#0b4f6c,#4cc9f0);">OB</div><span class="td-name">Omar Ba</span></div></td>
                <td class="td-amount">32 500 FCFA</td>
                <td><span class="status-pill pill-expediee">Expédiée</span></td>
                <td style="font-family:var(--mono);font-size:0.72rem;">17/02/2026</td>
              </tr>
              <tr>
                <td class="td-id">#1040</td>
                <td><div class="td-customer"><div class="mini-avatar" style="background:linear-gradient(135deg,#145a32,#00e5a0);">FS</div><span class="td-name">Fatou Sarr</span></div></td>
                <td class="td-amount">120 000 FCFA</td>
                <td><span class="status-pill pill-expediee">Expédiée</span></td>
                <td style="font-family:var(--mono);font-size:0.72rem;">16/02/2026</td>
              </tr>
              <tr>
                <td class="td-id">#1039</td>
                <td><div class="td-customer"><div class="mini-avatar" style="background:linear-gradient(135deg,#6a0572,#b48eff);">MD</div><span class="td-name">Moussa D.</span></div></td>
                <td class="td-amount">47 500 FCFA</td>
                <td><span class="status-pill pill-annulee">Annulée</span></td>
                <td style="font-family:var(--mono);font-size:0.72rem;">16/02/2026</td>
              </tr>
              <tr>
                <td class="td-id">#1038</td>
                <td><div class="td-customer"><div class="mini-avatar" style="background:linear-gradient(135deg,#b45309,#f4a261);">KN</div><span class="td-name">Khady Nd.</span></div></td>
                <td class="td-amount">68 000 FCFA</td>
                <td><span class="status-pill pill-attente">En attente</span></td>
                <td style="font-family:var(--mono);font-size:0.72rem;">15/02/2026</td>
              </tr>
              <tr>
                <td class="td-id">#1037</td>
                <td><div class="td-customer"><div class="mini-avatar" style="background:linear-gradient(135deg,#1a237e,#4fc3f7);">ID</div><span class="td-name">Ibou Diop</span></div></td>
                <td class="td-amount">15 000 FCFA</td>
                <td><span class="status-pill pill-livree">Livrée</span></td>
                <td style="font-family:var(--mono);font-size:0.72rem;">15/02/2026</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Top Products -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">
            <div class="card-dot" style="background:var(--purple);"></div>
            Top Produits
          </div>
          <div class="card-action">Voir tout →</div>
        </div>
        <div class="product-list">
          <div class="product-item">
            <span class="prod-rank">01</span>
            <div class="prod-img">👗</div>
            <div class="prod-info">
              <div class="prod-name">Robe Wax Premium</div>
              <div class="prod-cat">Mode • Femme</div>
              <div class="prod-bar-wrap"><div class="prod-bar" style="width:92%;background:var(--accent);"></div></div>
            </div>
            <div class="prod-stats">
              <div class="prod-rev">312k</div>
              <div class="prod-unit">47 vendus</div>
            </div>
          </div>
          <div class="product-item">
            <span class="prod-rank">02</span>
            <div class="prod-img">👟</div>
            <div class="prod-info">
              <div class="prod-name">Sneakers Cuir</div>
              <div class="prod-cat">Chaussures</div>
              <div class="prod-bar-wrap"><div class="prod-bar" style="width:74%;background:var(--green);"></div></div>
            </div>
            <div class="prod-stats">
              <div class="prod-rev">248k</div>
              <div class="prod-unit">31 vendus</div>
            </div>
          </div>
          <div class="product-item">
            <span class="prod-rank">03</span>
            <div class="prod-img">👔</div>
            <div class="prod-info">
              <div class="prod-name">Chemise Bazin</div>
              <div class="prod-cat">Mode • Homme</div>
              <div class="prod-bar-wrap"><div class="prod-bar" style="width:61%;background:var(--purple);"></div></div>
            </div>
            <div class="prod-stats">
              <div class="prod-rev">185k</div>
              <div class="prod-unit">28 vendus</div>
            </div>
          </div>
          <div class="product-item">
            <span class="prod-rank">04</span>
            <div class="prod-img">👜</div>
            <div class="prod-info">
              <div class="prod-name">Sac Tissé Artisanal</div>
              <div class="prod-cat">Accessoires</div>
              <div class="prod-bar-wrap"><div class="prod-bar" style="width:48%;background:var(--orange);"></div></div>
            </div>
            <div class="prod-stats">
              <div class="prod-rev">142k</div>
              <div class="prod-unit">22 vendus</div>
            </div>
          </div>
          <div class="product-item">
            <span class="prod-rank">05</span>
            <div class="prod-img">🧣</div>
            <div class="prod-info">
              <div class="prod-name">Écharpe Tie-Dye</div>
              <div class="prod-cat">Accessoires</div>
              <div class="prod-bar-wrap"><div class="prod-bar" style="width:35%;background:var(--red);"></div></div>
            </div>
            <div class="prod-stats">
              <div class="prod-rev">98k</div>
              <div class="prod-unit">17 vendus</div>
            </div>
          </div>
        </div>
      </div>

    </div>
@endsection

