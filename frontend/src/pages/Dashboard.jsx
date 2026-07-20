import { useI18n } from '../hooks/useI18n'
import { useState, useEffect } from 'react'
import { projects, tasks } from '../services/api'
import { FolderKanban, CheckSquare, Clock, AlertTriangle } from 'lucide-react'

export default function Dashboard() {
  const { t } = useI18n()
  const [stats, setStats] = useState({ projects: 0, tasks: 0, inProgress: 0, overdue: 0 })
  useEffect(() => {
    Promise.all([projects.list(), tasks.list()]).then(([p, tasksRes]) => {
      const taskList = tasksRes.data.data || t.data || []
      setStats({
        projects: (p.data.data || p.data || []).length,
        tasks: taskList.length,
        inProgress: taskList.filter(x => x.status === 'in_progress').length,
        overdue: taskList.filter(x => x.due_date && new Date(x.due_date) < new Date()).length,
      })
    }).catch(() => {})
  }, [])

  return (
    <div>
      <h2 className="text-2xl font-bold mb-6">{t('dashboard.title')}</h2>
      <div className="grid grid-cols-4 gap-4">
        {[
          { label: 'Proyectos', value: stats.projects, icon: FolderKanban, color: 'bg-emerald-500' },
          { label: 'Tareas', value: stats.tasks, icon: CheckSquare, color: 'bg-blue-500' },
          { label: 'En Progreso', value: stats.inProgress, icon: Clock, color: 'bg-yellow-500' },
          { label: 'Vencidas', value: stats.overdue, icon: AlertTriangle, color: 'bg-red-500' },
        ].map(({ label, value, icon: Icon, color }) => (
          <div key={label} className="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4">
            <div className={`${color} p-3 rounded-lg text-white`}><Icon size={24} /></div>
            <div><p className="text-sm text-gray-500">{label}</p><p className="text-2xl font-bold">{value}</p></div>
          </div>
        ))}
      </div>
    </div>
  )
}
