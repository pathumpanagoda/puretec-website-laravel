@extends('layouts.app')

@section('title', 'Customer Feedbacks')
@section('description', "See what our clients have to say about Puretec's technology solutions and services.")

@section('content')
<div class="listing-page">
  <section class="listing-hero">
    <div class="container">
      <div class="section-header centered animate-on-scroll">
        <div class="section-eyebrow-tag">Client Reviews</div>
        <div class="section-header-line"></div>
        <h1 class="section-header-title">Customer Feedbacks</h1>
        <p class="section-header-subtitle">
          Don't just take our word for it. Here's what our valued clients have to say about working with Puretec.
        </p>
      </div>
    </div>
  </section>

  <section class="listing-body surface-light">
    <div class="container">
    @if($feedbacks->isEmpty())
      <div class="listing-empty animate-on-scroll scale-in">
        <i class="fas fa-comment-dots listing-empty-icon"></i>
        <h3>No feedbacks yet</h3>
        <p>Check back later to see what our customers are saying.</p>
      </div>
    @else
      <div class="listing-grid">
        @foreach($feedbacks as $index => $feedback)
        <div class="feedback-card animate-on-scroll stagger-{{ ($index % 4) + 1 }}">
          <div class="feedback-card-quote">&ldquo;</div>
          <p class="feedback-card-text">{!! nl2br(e($feedback->feedback)) !!}</p>

          <div class="feedback-card-stars">
            {!! star_rating_html($feedback->rating) !!}
          </div>

          <div class="feedback-card-customer">
            <div class="feedback-card-avatar">
              @if($feedback->imageUrl)
                <img src="{{ asset($feedback->imageUrl) }}" alt="{{ $feedback->customerName }}">
              @else
                <span class="feedback-card-avatar-initial">{{ strtoupper(substr($feedback->customerName, 0, 1)) }}</span>
              @endif
            </div>
            <div class="feedback-card-customer-info">
              <span class="feedback-card-customer-name">{{ $feedback->customerName }}</span>
              @if($feedback->company)
                <span class="feedback-card-company">{{ $feedback->company }}</span>
              @endif
            </div>
          </div>
        </div>
        @endforeach
      </div>
    @endif
    </div>
  </section>
</div>
@endsection
