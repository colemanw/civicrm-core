'use strict';

describe('civi-count-marker', () => {
  let container;

  beforeEach(() => {
    container = document.createElement('div');
    document.body.appendChild(container);
  });

  afterEach(() => {
    container.remove();
  });

  it('renders numeric counts including zero without loading state', () => {
    container.innerHTML = '<civi-count-marker count="12"></civi-count-marker>';
    const marker = container.querySelector('civi-count-marker');

    expect(marker.innerText).toBe('12');
    expect(marker.classList.contains('crm-count-loading')).toBe(false);

    marker.setAttribute('count', '0');
    expect(marker.innerText).toBe('0');
    expect(marker.classList.contains('crm-count-loading')).toBe(false);
  });

  it('shows a loading state when count is empty or non-numeric and preserves previous count text', () => {
    container.innerHTML = '<civi-count-marker count=""></civi-count-marker>';
    const marker = container.querySelector('civi-count-marker');

    expect(marker.classList.contains('crm-count-loading')).toBe(true);
    expect(marker.querySelector('i.fa-question')).not.toBeNull();

    marker.setAttribute('count', '42');
    expect(marker.innerText).toBe('42');
    expect(marker.classList.contains('crm-count-loading')).toBe(false);

    // Clearing count while reloading keeps previous number blurred instead of replacing with '?'
    marker.setAttribute('count', '');
    expect(marker.innerText).toBe('42');
    expect(marker.classList.contains('crm-count-loading')).toBe(true);
  });

  it('renders an explicit question icon without loading state when count is "?"', () => {
    container.innerHTML = '<civi-count-marker count="42"></civi-count-marker>';
    const marker = container.querySelector('civi-count-marker');

    marker.setAttribute('count', '?');
    expect(marker.classList.contains('crm-count-loading')).toBe(false);
    expect(marker.querySelector('i.fa-question')).not.toBeNull();
  });
});
