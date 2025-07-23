import Vue from "vue";
import Router from "vue-router";

Vue.use(Router);
const Index = () => import('@analytics/modules/Index')
const MonitoringTaskExecutionTime = () => import('@analytics/modules/Index/MonitoringTaskExecutionTime')
const MonitoringClosedTask = () => import('@analytics/modules/Index/MonitoringClosedTask')
const PlanFact = () => import('@analytics/modules/Index/PlanFact')
const ProductionStandardHours = () => import('@analytics/modules/Index/ProductionStandardHours')
const ErrorReport = () => import('@analytics/modules/Index/ErrorReport')
const TaskEfficiency = () => import('@analytics/modules/Index/TaskEfficiency')
const CompaniesAnalytics = () => import('@analytics/modules/Index/CompaniesAnalytics')
const TaskSummary = () => import('@analytics/modules/Index/TaskSummary')
const BoSummary = () => import('@analytics/modules/Index/BoSummary');
const Financial = () => import('@analytics/modules/Financial')
const PL = () => import('@analytics/modules/Financial/PL')
const Revenue = () => import('@analytics/modules/Financial/Revenue')
const ConsolidatedBanks = () => import('@analytics/modules/Financial/ConsolidatedBanks')
const AgentsIncome = () => import('@analytics/modules/Financial/AgentsIncome')
const InternshipEffectiveness = () => import('@analytics/modules/Financial/InternshipEffectiveness')
const Salary = () => import('@analytics/modules/Financial/Salary')
const DepartmentIncome = () => import('@analytics/modules/Financial/DepartmentIncome')
const Sales = () => import('@analytics/modules/Sales')
const CreatedBids = () => import('@analytics/modules/Sales/CreatedBids')
const IssuedBg = () => import('@analytics/modules/Sales/IssuedBg')
const AdvertisingTraffic = () => import('@analytics/modules/Sales/AdvertisingTraffic')
const ConversionOfSource = () => import('@analytics/modules/Sales/ConversionOfSource')
const Error403 = () => import("@/js/api/Pages/Errors/Error403.vue");

const router = new Router({
  mode: "history",
  routes: [
    {
      name: "analytics",
      path: "/analytics/main",
      component: Index,
      meta: {
        title: "Аналитика",
        permissions: ["analytic.read"]
      },
      children: [
        {
          path: "/",
          redirect: { name: "monitoring-task-execution-time" }
        },
        {
          name: "monitoring-task-execution-time",
          path: "/analytics/monitoring-task-execution-time",
          component: MonitoringTaskExecutionTime,
          meta: {
            title: "Мониторинг времени выполнения задач",
            permissions: ["analytic.read"]
          },
        },
        {
          name: "monitoring-closed-task",
          path: "/analytics/monitoring-closed-task",
          component: MonitoringClosedTask,
          meta: {
            title: "Задачи, закрытые за 24ч",
            permissions: ["analytic.read"]
          },
        },
        {
          name: "plan-fact",
          path: "/analytics/plan-fact",
          component: PlanFact,
          meta: {
            title: "План/факт",
            permissions: ["analytic.read"]
          },
        },
        {
          name: "production-standard-hours",
          path: "/analytics/production-standard-hours",
          component: ProductionStandardHours,
          meta: {
            title: "Выработка нормы часов за месяц",
            permissions: ["analytic.read"]
          },
        },
        {
          name: "error-report",
          path: "/analytics/error-report",
          component: ErrorReport,
          meta: {
            title: "Отчет по ошибкам",
            permissions: ["analytic.read"]
          },
        },
        {
          name: "task-efficiency",
          path: "/analytics/task-efficiency",
          component: TaskEfficiency,
          meta: {
            title: "Эффективность задач, поставленных ОП в ОА",
            permissions: ["analytic.read"]
          },
        },
        {
          name: "companies-analytics",
          path: "/analytics/companies-analytics",
          component: CompaniesAnalytics,
          meta: {
            title: "Компании в аналитике",
            permissions: ["analytic.read"]
          },
        },
        {
          name: "task-summary",
          path: "/analytics/task-summary",
          component: TaskSummary,
          meta: {
            title: "Сводка",
            permissions: ["analytic.read"]
          },
        },
        {
          name: "bo-summary",
          path: "/analytics/bo-summary",
          component: BoSummary,
          meta: {
            title: "Сводка БО",
            permissions: ["analytic.read"]
          },
        },
      ],
    },

    {
      name: "financial",
      path: "/analytics/financial",
      component: Financial,
      meta: {
        title: "Фин. отчетность",
        permissions: ["analytic.read", "analytic.financial.read"]
      },
      children: [
        {
          path: "/",
          redirect: { name: "pl" }
        },
        {
          name: "pl",
          path: "/analytics/financial/pl",
          component: PL,
          meta: {
            title: "P&L",
            permissions: ["analytic.read", "analytic.financial.read"]
          },
        },
        {
          name: "revenue",
          path: "/analytics/financial/revenue",
          component: Revenue,
          meta: {
            title: "Еженедельный отчет по выручке",
            permissions: ["analytic.read", "analytic.financial.read"]
          },
        },
        {
          name: "consolidated-banks",
          path: "/analytics/financial/consolidated-banks",
          component: ConsolidatedBanks,
          meta: {
            title: "Сводный отчет по банкам",
            permissions: ["analytic.read", "analytic.financial.read"]
          },
        },
        {
          name: "agents-income",
          path: "/analytics/financial/agents-income",
          component: AgentsIncome,
          meta: {
            title: "Доход агентов",
            permissions: ["analytic.read", "analytic.financial.read"]
          },
        },
        {
          name: "internship-effectiveness",
          path: "/analytics/financial/internship-effectiveness",
          component: InternshipEffectiveness,
          meta: {
            title: "Год работы",
            permissions: ["analytic.read", "analytic.financial.read"]
          },
        },
        {
          name: "salary",
          path: "/analytics/financial/salary",
          component: Salary,
          meta: {
            title: "Зарплата МОП",
            permissions: ["analytic.read", "analytic.financial.read"]
          },
        },
        {
          name: "department-income",
          path: "/analytics/financial/department-income",
          component: DepartmentIncome,
          meta: {
            title: "Доход по отделам: план/факт",
            permissions: ["analytic.read", "analytic.financial.read"]
          },
        },
      ]
    },

    {
      name: "sales",
      path: "/analytics/sales",
      component: Sales,
      meta: {
        title: "Продажи",
        permissions: ["analytic.read", "analytic.sales.read"]
      },
      children: [
        {
          path: "/",
          redirect: { name: "created-bids" }
        },
        {
          name: "created-bids",
          path: "/analytics/sales/created-bids",
          component: CreatedBids,
          meta: {
            title: "Созданные заявки",
            permissions: ["analytic.read", "analytic.sales.read"]
          },
        },
        {
          name: "issued-bg",
          path: "/analytics/sales/issued-bg",
          component: IssuedBg,
          meta: {
            title: "Выданные гарантии",
            permissions: ["analytic.read", "analytic.sales.read"]
          },
        },
        {
          name: "advertising-traffic",
          path: "/analytics/sales/advertising-traffic",
          component: AdvertisingTraffic,
          meta: {
            title: "Рекламный трафик",
            permissions: ["analytic.read", "analytic.sales.read"]
          },
        },
        {
          name: "conversion-of-source",
          path: "/analytics/sales/conversion-of-source",
          component: ConversionOfSource,
          meta: {
            title: "Конверсия площадок",
            permissions: ["analytic.read", "analytic.sales.read"]
          },
        },
      ]
    },

    {
      path: "/analytics/error/403",
      component: Error403,
      name: "error403",
      meta: {
        title: "Доступ запрещен"
      }
    },
  ]
});

const hasAllPermissions = (permissions) => {
  return permissions.every(p => (window.user.permissions ?? []).includes(p))
}

const checkPermission = (to, from, next) => {
  if (!!to.meta.permissions && !hasAllPermissions(to.meta.permissions)) {
    next({ name: 'error403' })
    return;
  }
  next()
}

router.beforeEach(async (to, from, next) => {
  checkPermission(to, from, next);
});

export default router;
