// Filters that apply as soon as they change
document.querySelectorAll('[data-submit]').forEach((field) => {
  field.addEventListener('change', () => { if (field.value || field.tagName === 'SELECT') field.form.submit() })
})

document.querySelector('[data-print]')?.addEventListener('click', () => window.print())

// Dialogs close from Cancel, the Escape key or a click outside
document.querySelectorAll('dialog').forEach((dialog) => {
  dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close())
  dialog.addEventListener('mousedown', (event) => { if (event.target === dialog) dialog.close() })
})

// One dialog adds and edits
const expenseDialog = document.getElementById('expenseDialog')
function openExpense(expense) {
  const form = expenseDialog.querySelector('form')
  const { elements } = form
  form.reset()
  elements.action.value = expense ? 'update' : 'add'
  elements.id.value = expense?.id ?? ''
  elements.amount.value = expense?.amount ?? ''
  elements.category.value = expense?.category ?? ''
  elements.expense_date.value = expense?.expense_date ?? elements.expense_date.dataset.today
  elements.paid_to.value = expense?.paid_to ?? ''
  elements.method.value = expense ? expense.method ?? '' : 'Cash'
  elements.note.value = expense?.note ?? ''
  document.getElementById('expenseTitle').textContent = expense ? 'Edit expense' : 'Add expense'
  expenseDialog.querySelector('[data-save]').textContent = expense ? 'Save changes' : 'Add expense'
  expenseDialog.showModal()
  elements.amount.focus()
}
document.querySelector('[data-add]')?.addEventListener('click', () => openExpense(null))
document.querySelectorAll('[data-edit]').forEach((button) => {
  button.addEventListener('click', () => openExpense(JSON.parse(button.dataset.edit)))
})

const deleteDialog = document.getElementById('deleteDialog')
document.querySelectorAll('[data-delete]').forEach((button) => {
  button.addEventListener('click', () => {
    deleteDialog.querySelector('[name=id]').value = button.dataset.delete
    deleteDialog.querySelector('[data-text]').textContent = button.dataset.text
    deleteDialog.showModal()
  })
})

// Budgets: one dialog sets and changes
const budgetDialog = document.getElementById('budgetDialog')
document.querySelectorAll('[data-budget]').forEach((button) => {
  button.addEventListener('click', () => {
    const { category, amount } = JSON.parse(button.dataset.budget)
    const { elements } = budgetDialog.querySelector('form')
    elements.category.value = category
    elements.category.readOnly = Boolean(category)
    elements.amount.value = amount || ''
    document.getElementById('budgetTitle').textContent = category ? `Budget for ${category}` : 'New budget'
    budgetDialog.querySelector('[data-remove]').hidden = !amount
    budgetDialog.showModal()
    elements[category ? 'amount' : 'category'].focus()
  })
})

// Monthly chart. A click opens the report of that month.
const canvas = document.getElementById('monthsChart')
if (canvas && window.Chart) {
  const { labels, months, names, totals, currency, budget } = JSON.parse(document.getElementById('chartData').textContent)
  const css = getComputedStyle(document.documentElement)
  const color = (name) => css.getPropertyValue(name).trim()
  const last = totals.length - 1

  Chart.defaults.font.family = getComputedStyle(document.body).fontFamily
  Chart.defaults.font.size = 12
  Chart.defaults.color = color('--soft')

  const chart = new Chart(canvas, {
    type: 'bar',
    data: {
      labels,
      datasets: [{
        data: totals,
        backgroundColor: totals.map((_, i) => color(i === last ? '--green' : '--green-mid')),
        hoverBackgroundColor: color('--green-deep'),
        borderRadius: 6,
        maxBarThickness: 34,
        categoryPercentage: 0.75,
      }, ...(budget ? [{
        type: 'line',
        order: -1,
        data: totals.map(() => budget),
        borderColor: color('--up'),
        borderWidth: 1.5,
        borderDash: [5, 4],
        pointRadius: 0,
        pointHoverRadius: 0,
      }] : [])],
    },
    options: {
      maintainAspectRatio: false,
      animation: false,
      interaction: { mode: 'index', intersect: false },
      onClick: (_, bars) => { if (bars.length) location.href = `monthly.php?month=${months[bars[0].index]}` },
      onHover: (event, bars) => { event.native.target.style.cursor = bars.length ? 'pointer' : 'default' },
      plugins: {
        legend: { display: false },
        tooltip: {
          displayColors: false,
          padding: 10,
          backgroundColor: color('--ink'),
          callbacks: {
            title: ([item]) => names[item.dataIndex],
            label: (item) => (item.datasetIndex ? 'Budget now: ' : 'Spent: ') + currency + item.raw.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
          },
        },
      },
      scales: {
        x: { grid: { display: false }, border: { color: color('--line') } },
        y: {
          beginAtZero: true,
          border: { display: false },
          grid: { color: color('--line') },
          ticks: { maxTicksLimit: 5, callback: (value) => currency + value.toLocaleString('en-US') },
        },
      },
    },
  })
  // The bundled font can arrive after the first drawing.
  document.fonts.ready.then(() => chart.update())
}

const ring = document.getElementById('shareChart')
if (ring && window.Chart) {
  const slices = JSON.parse(document.getElementById('shareData').textContent)
  new Chart(ring, {
    type: 'doughnut',
    data: { labels: slices.map((s) => s.name), datasets: [{ data: slices.map((s) => s.total), backgroundColor: slices.map((s) => s.color), borderWidth: 2, borderColor: '#fff', borderRadius: 3 }] },
    options: { cutout: '72%', animation: false, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { enabled: false } }, events: [] },
  })
}
