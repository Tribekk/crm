import Vue from "vue";
import Router from "vue-router";

Vue.use(Router);
const Index = () => import('@analytics/modules/Index')
const CreatedBids = () => import('@analytics/modules/CreatedBids')
const IssuedBg = () => import('@analytics/modules/IssuedBg')
const AdvertisingTraffic = () => import('@analytics/modules/AdvertisingTraffic')
const PL = () => import('@analytics/modules/PL')
const Revenue = () => import('@analytics/modules/Revenue')
const ConsolidatedBanks = () => import('@analytics/modules/ConsolidatedBanks')
const InternshipEffectiveness = () => import('@analytics/modules/InternshipEffectiveness')
const MonitoringTaskExecutionTime = () => import('@analytics/modules/MonitoringTaskExecutionTime')
const MonitoringClosedTask = () => import('@analytics/modules/MonitoringClosedTask')
const PlanFact = () => import('@analytics/modules/PlanFact')
const ProductionStandardHours = () => import('@analytics/modules/ProductionStandardHours')
const TaskEfficiency = () => import('@analytics/modules/TaskEfficiency')

const router = new Router({
  mode: "history",
  routes: [
    {
      name: "analytics",
      path: "/analytics",
      component: Index,
      meta: {
        title: "Аналитика",
        permissions: ["analytic.read"]
      },
    },
    {
      name: "created-bids",
      path: "/analytics/created-bids",
      component: CreatedBids,
      meta: {
        title: "Созданные заявки",
        permissions: ["analytic.read"]
      },
    },
    {
      name: "issued-bg",
      path: "/analytics/issued-bg",
      component: IssuedBg,
      meta: {
        title: "Выданные гарантии",
        permissions: ["analytic.read"]
      },
    },
    {
      name: "advertising-traffic",
      path: "/analytics/advertising-traffic",
      component: AdvertisingTraffic,
      meta: {
        title: "Рекламный трафик",
        permissions: ["analytic.read"]
      },
    },
    {
      name: "pl",
      path: "/analytics/pl",
      component: PL,
      meta: {
        title: "P&L",
        permissions: ["analytic.read"]
      },
    },
    {
      name: "revenue",
      path: "/analytics/revenue",
      component: Revenue,
      meta: {
        title: "Еженедельный отчет по выручке",
        permissions: ["analytic.read"]
      },
    },
    {
      name: "consolidated-banks",
      path: "/analytics/consolidated-banks",
      component: ConsolidatedBanks,
      meta: {
        title: "Сводный отчет по банкам",
        permissions: ["analytic.read"]
      },
    },
    {
      name: "internship-effectiveness",
      path: "/analytics/internship-effectiveness",
      component: InternshipEffectiveness,
      meta: {
        title: "Эффективность стажировки",
        permissions: ["analytic.read"]
      },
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
        title: "Контроль закрытых аналитиком задач",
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
      name: "task-efficiency",
      path: "/analytics/task-efficiency",
      component: TaskEfficiency,
      meta: {
        title: "Эффективность задач, поставленных ОП в ОА",
        permissions: ["analytic.read"]
      },
    },
  ]
});

export default router;
