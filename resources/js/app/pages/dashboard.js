import { API } from '../api/client';
import { 
  Chart, 
  ArcElement, 
  Tooltip, 
  Legend, 
  PieController,
  DoughnutController, 
  LineController, 
  LineElement, 
  PointElement, 
  LinearScale, 
  CategoryScale,
  Filler 
} from 'chart.js';
import ChartDataLabels from 'chartjs-plugin-datalabels';

// Register Chart.js components
Chart.register(
  ArcElement, 
  Tooltip, 
  Legend, 
  PieController,
  DoughnutController, 
  LineController, 
  LineElement, 
  PointElement, 
  LinearScale, 
  CategoryScale,
  Filler,
  ChartDataLabels
);

let studentChart = null;
let facultyChart = null;
let trendChart = null;

function updateStudentChart(stats) {
  const ctx = document.getElementById('studentChart');
  if (!ctx) {
    console.warn('Student chart canvas not found');
    return;
  }

  const enrolled = stats.student_breakdown?.enrolled || 0;
  const inactive = stats.student_breakdown?.inactive || 0;
  const total = enrolled + inactive;
  
  // Ensure at least minimal data for chart to render
  const enrolledData = enrolled > 0 ? enrolled : (total === 0 ? 1 : 0);
  const inactiveData = inactive > 0 ? inactive : (total === 0 ? 1 : 0);
  const displayTotal = enrolledData + inactiveData;

  const chartData = {
    labels: ['Enrolled', 'Inactive'],
    datasets: [{
      data: [enrolledData, inactiveData],
      backgroundColor: [
        '#10b981',  // Green for enrolled
        '#ef4444'   // Red for inactive
      ],
      borderWidth: 2,
      borderColor: '#fff'
    }]
  };

  const config = {
    type: 'pie',
    data: chartData,
    plugins: [ChartDataLabels],
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              const label = context.label || '';
              const value = context.parsed || 0;
              const percent = displayTotal > 0 ? Math.round((value / displayTotal) * 100) : 0;
              const displayValue = (value === 1 && total === 0) ? 0 : value;
              return label + ': ' + displayValue + ' (' + percent + '%)';
            }
          }
        },
        datalabels: {
          color: '#fff',
          font: {
            weight: 'bold',
            size: 14
          },
          anchor: 'center',
          align: 'center',
          offset: 0,
          formatter: function(value, context) {
            const percent = displayTotal > 0 ? Math.round((value / displayTotal) * 100) : 0;
            // Only show percentage if it's meaningful (not placeholder data)
            if (total === 0 && value === 1) return '';
            return percent > 0 ? percent + '%' : '';
          }
        }
      }
    }
  };

  if (studentChart) {
    studentChart.data = chartData;
    studentChart.update();
  } else {
    studentChart = new Chart(ctx, config);
  }
}

function updateFacultyChart(stats) {
  const ctx = document.getElementById('facultyChart');
  if (!ctx) {
    console.warn('Faculty chart canvas not found');
    return;
  }

  const fullTime = stats.faculty_breakdown?.full_time || 0;
  const partTime = stats.faculty_breakdown?.part_time || 0;
  const total = fullTime + partTime;
  
  // Ensure at least minimal data for chart to render
  const fullTimeData = fullTime > 0 ? fullTime : (total === 0 ? 1 : 0);
  const partTimeData = partTime > 0 ? partTime : (total === 0 ? 1 : 0);
  const displayTotal = fullTimeData + partTimeData;

  const chartData = {
    labels: ['Full-time', 'Inactive'],
    datasets: [{
      data: [fullTimeData, partTimeData],
      backgroundColor: [
        '#8b5cf6',  // Purple for full-time
        '#ec4899'   // Pink for inactive
      ],
      borderWidth: 2,
      borderColor: '#fff'
    }]
  };

  const config = {
    type: 'pie',
    data: chartData,
    plugins: [ChartDataLabels],
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              const label = context.label || '';
              const value = context.parsed || 0;
              const percent = displayTotal > 0 ? Math.round((value / displayTotal) * 100) : 0;
              const displayValue = (value === 1 && total === 0) ? 0 : value;
              return label + ': ' + displayValue + ' (' + percent + '%)';
            }
          }
        },
        datalabels: {
          color: '#fff',
          font: {
            weight: 'bold',
            size: 14
          },
          anchor: 'center',
          align: 'center',
          offset: 0,
          formatter: function(value, context) {
            const percent = displayTotal > 0 ? Math.round((value / displayTotal) * 100) : 0;
            // Only show percentage if it's meaningful (not placeholder data)
            if (total === 0 && value === 1) return '';
            return percent > 0 ? percent + '%' : '';
          }
        }
      }
    }
  };

  if (facultyChart) {
    facultyChart.data = chartData;
    facultyChart.update();
  } else {
    facultyChart = new Chart(ctx, config);
  }
}

function updateTrendChart(stats) {
  const ctx = document.getElementById('trendChart');
  if (!ctx) return;

  const courseTrend = stats.course_trend || [];
  const departmentTrend = stats.department_trend || [];

  const labels = courseTrend.map(item => item.month);
  const courseValues = courseTrend.map(item => item.value);
  const departmentValues = departmentTrend.map(item => item.value);

  // Update total courses display
  const totalCoursesEl = document.getElementById('total-courses-trend');
  if (totalCoursesEl && courseValues.length > 0) {
    totalCoursesEl.textContent = courseValues[courseValues.length - 1];
  }

  const chartData = {
    labels: labels,
    datasets: [
      {
        label: 'Courses',
        data: courseValues,
        borderColor: '#6366f1',
        backgroundColor: 'rgba(99, 102, 241, 0.1)',
        tension: 0.4,
        fill: true,
        pointRadius: 5,
        pointBackgroundColor: '#6366f1',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointHoverRadius: 7
      },
      {
        label: 'Departments',
        data: departmentValues,
        borderColor: '#ec4899',
        backgroundColor: 'rgba(236, 72, 153, 0.1)',
        tension: 0.4,
        fill: true,
        pointRadius: 5,
        pointBackgroundColor: '#ec4899',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointHoverRadius: 7
      }
    ]
  };

  const config = {
    type: 'line',
    data: chartData,
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: {
        mode: 'index',
        intersect: false
      },
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: 'rgba(0, 0, 0, 0.8)',
          padding: 12,
          cornerRadius: 6,
          titleFont: {
            size: 13
          },
          bodyFont: {
            size: 12
          }
        }
      },
      scales: {
        x: {
          grid: {
            display: false
          },
          ticks: {
            font: {
              size: 11
            }
          }
        },
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.05)',
            drawBorder: false
          },
          ticks: {
            font: {
              size: 11
            }
          }
        }
      }
    }
  };

  if (trendChart) {
    trendChart.data = chartData;
    trendChart.update();
  } else {
    trendChart = new Chart(ctx, config);
  }
}

export async function initDashboard() {
  // Wait a bit to ensure DOM is ready
  await new Promise(resolve => setTimeout(resolve, 100));
  
  try {
    const s = await API.stats();
    const byId = id => document.getElementById(id);
    const set = (id, val) => { const el = byId(id); if (el) el.textContent = val; };
    set('total-students', s.students);
    set('total-faculty', s.faculty);
    set('academic-year', s.year || '2025-2026');
    
    // Update all charts
    updateStudentChart(s);
    updateFacultyChart(s);
    updateTrendChart(s);
  } catch (e) {
    console.error('Failed to load dashboard stats', e);
  }
  // Auto-refresh when page becomes visible or every 15s
  let timer = setInterval(async () => {
    try {
      const s = await API.stats();
      const byId = id => document.getElementById(id);
      const set = (id, val) => { const el = byId(id); if (el) el.textContent = val; };
      set('total-students', s.students);
      set('total-faculty', s.faculty);
      set('academic-year', s.year || '2025-2026');
      
      // Update all charts
      updateStudentChart(s);
      updateFacultyChart(s);
      updateTrendChart(s);
    } catch (e) { /* ignore transient errors */ }
  }, 15000);
  document.addEventListener('visibilitychange', async () => {
    if (document.visibilityState === 'visible') {
      try {
        const s = await API.stats();
        const byId = id => document.getElementById(id);
        const set = (id, val) => { const el = byId(id); if (el) el.textContent = val; };
        set('total-students', s.students);
        set('total-faculty', s.faculty);
        set('academic-year', s.year || '2025-2026');
        
        // Update all charts
        updateStudentChart(s);
        updateFacultyChart(s);
        updateTrendChart(s);
      } catch (e) { /* ignore */ }
    }
  });
}


