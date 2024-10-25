import {TaskLogEventType, TaskStatus} from "@/js/api/Enums/EnumList";

export default class {
  static build(record) {
    if (!record.content?.old || !record.content?.new) {
      return record.type
    }

    if (record.type === TaskLogEventType.STATUS_CHANGE.id) {
      return this.buildStatusChangeTitle(record)
    }

    if (record.type === TaskLogEventType.RESPONSIBLE_CHANGE.id) {
      return this.buildResponsibleChangeTitle(record)
    }

    if (record.type === TaskLogEventType.ESTIMATE_CHANGE.id) {
      return this.buildEstimateChangeTitle(record)
    }

    return record.type
  }

  static buildStatusChangeTitle(record) {
    const status = record.content.new.status

    switch (status) {
      case TaskStatus.NEW.id :
        return 'Задача создана'
      case TaskStatus.EXECUTING.id :
        return 'Задача взята в работу'
      case TaskStatus.PAUSED.id :
        return 'Задача поставлена на паузу'
      case TaskStatus.FINISHED.id :
        return 'Задача завершена'
      case TaskStatus.RETURNED.id :
        return 'Задача возвращена'
    }

    return record.type
  }

  static buildResponsibleChangeTitle(record) {
    if (!record.content.old.responsible_fio || !record.content.new.responsible_fio) {
      return record.type
    }

    let title = `Изменен исполнитель с "${record.content.old.responsible_fio}" на "${record.content.new.responsible_fio}"`

    if (record.content.old.estimate_string && record.content.new.estimate_string) {
      title += `, срок с "${record.content.old.estimate_string}" на "${record.content.new.estimate_string}"`
    }

    return title
  }

  static buildEstimateChangeTitle(record) {
    if (!record.content.old.estimate_string && !!record.content.new.estimate_string) {
      return `Установлена оценка сроков: "${record.content.new.estimate_string}"`
    }
    if (!record.content.old.estimate_string || !record.content.new.estimate_string) {
      return record.type
    }

    return `Изменена оценка сроков с "${record.content.old.estimate_string}" на "${record.content.new.estimate_string}"`
  }
}
